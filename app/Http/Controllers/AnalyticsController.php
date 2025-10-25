<?php

namespace App\Http\Controllers;

use App\Models\LaundryTransaction;
use App\Models\InventoryItem;
use App\Models\Branch;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{
    protected function getBaseQuery(Request $request, $user)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'branch_id' => 'nullable|exists:branches,id',
            'granularity' => 'nullable|in:daily,monthly',
            'service_limit' => 'nullable|in:5',
        ]);

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : now()->endOfDay();
        $branchId = $request->input('branch_id');
        $granularity = $request->input('granularity', 'daily');
        $serviceLimit = $request->input('service_limit');

        $query = LaundryTransaction::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('customer_id');

        if ($user->role !== 'admin' && !$branchId) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return [$query, $startDate, $endDate, $branchId, $granularity, $serviceLimit];
    }

    protected function getStats($query)
    {
        return $query->selectRaw('
            DATE(created_at) as date,
            DATE_FORMAT(created_at, "%Y-%m") as month,
            service_type_id,
            branch_id,
            status,
            COUNT(*) as transaction_count,
            SUM(amount) as total_sales
        ')
        ->groupBy('date', 'month', 'service_type_id', 'branch_id', 'status')
        ->with(['serviceType', 'branch'])
        ->get();
    }

    protected function getRevenueTrends($stats, $granularity)
    {
        $groupBy = $granularity === 'monthly' ? 'month' : 'date';
        return $stats->groupBy($groupBy)->map(function ($group, $key) use ($granularity) {
            return [
                $granularity => $key,
                'total_orders' => $group->sum('transaction_count'),
                'total_sales' => $group->sum('total_sales'),
            ];
        })->values();
    }

    protected function getServiceStats($stats, $serviceLimit = null)
    {
        $grouped = $stats->groupBy(function ($item) {
            return $item->service_type_id . '|' . $item->branch_id;
        })->map(function ($group) {
            $first = $group->first();
            return [
                'service_type_id' => $first->service_type_id,
                'serviceType' => (object) [
                    'name' => ($first->serviceType->name ?? 'Unknown Service') . ' (' . ($first->branch->name ?? 'Unknown Branch') . ')'
                ],
                'transaction_count' => $group->sum('transaction_count'),
                'total_revenue' => $group->sum('total_sales'),
                'revenue_per_transaction' => $group->sum('transaction_count') > 0 ? $group->sum('total_sales') / $group->sum('transaction_count') : 0,
            ];
        });

        return $serviceLimit ? $grouped->sortByDesc('transaction_count')->take($serviceLimit)->values() : $grouped->values();
    }

    /**
     * Build branch stats for all branches (include branches with zero transactions)
     *
     * @param \Illuminate\Support\Collection $stats
     * @param \Illuminate\Support\Carbon $startDate
     * @param \Illuminate\Support\Carbon $endDate
     * @param \App\Models\User $user
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    protected function getBranchStats($stats, $startDate, $endDate, $user, $branchId = null)
    {
        // determine branches to include (respect user role and explicit branch filter)
        $branchesQuery = Branch::query();
        if ($branchId) {
            $branchesQuery->where('id', $branchId);
        } elseif ($user->role !== 'admin') {
            $branchesQuery->where('id', $user->branch_id);
        }

        $branches = $branchesQuery->get();

        return $branches->map(function ($branch) use ($stats, $startDate, $endDate) {
            $branchStats = $stats->where('branch_id', $branch->id);
            $totalRevenue = $branchStats->sum('total_sales');

            $previousMonth = LaundryTransaction::where('branch_id', $branch->id)
                ->whereBetween('created_at', [
                    $startDate->copy()->subMonth()->startOfMonth(),
                    $endDate->copy()->subMonth()->endOfMonth(),
                ])
                ->sum('amount');

            $revenueChange = $previousMonth > 0 ? (($totalRevenue - $previousMonth) / $previousMonth * 100) : ($totalRevenue > 0 ? 100 : 0);

            return [
                'branch_id' => $branch->id,
                'branch' => $branch,
                'total_revenue' => $totalRevenue,
                'previous_revenue' => $previousMonth,
                'revenue_change' => $revenueChange,
            ];
        })->values();
    }

    protected function getStatusStats($stats)
    {
        return $stats->groupBy('status')->map(function ($group) {
            return [
                'status' => $group->first()->status,
                'count' => $group->sum('transaction_count'),
            ];
        })->values();
    }

    protected function getMostUsedItems($user, $startDate, $endDate, $branchId)
    {
        try {
            Log::debug('getMostUsedItems called', [
                'start' => $startDate->format('Y-m-d H:i:s'),
                'end' => $endDate->format('Y-m-d H:i:s'),
                'branchId' => $branchId,
                'user_role' => $user->role ?? null,
            ]);
        } catch (\Exception $e) {
            Log::debug('getMostUsedItems - logging failed: ' . $e->getMessage());
        }
        // Prefer actual per-transaction inventory usage recorded in `inventory_transaction`.
        // Fall back to service-defined inventory quantities in `inventory_service_type` only if no transaction usage exists for the period.

        // First attempt: aggregate from inventory_transaction (accurate per-transaction usage)
        $query = InventoryItem::query()
            ->selectRaw(
                'inventory_items.id, inventory_items.name, inventory_items.quantity as remaining_quantity, laundry_transactions.branch_id, branches.name as branch_name, SUM(inventory_transaction.quantity) as total_quantity'
            )
            ->join('inventory_transaction', 'inventory_items.id', '=', 'inventory_transaction.inventory_id')
            ->join('laundry_transactions', 'inventory_transaction.transaction_id', '=', 'laundry_transactions.id')
            ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->whereNotNull('laundry_transactions.customer_id')
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
            ->groupBy('inventory_items.id', 'inventory_items.name', 'inventory_items.quantity', 'laundry_transactions.branch_id', 'branches.name')
            ->orderByDesc('total_quantity')
            ->take(5);

        try {
            Log::debug('getMostUsedItems - inventory transaction query', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings(),
            ]);
        } catch (\Exception $e) {
            Log::debug('getMostUsedItems - could not log inventory query: ' . $e->getMessage());
        }
        $items = $query->get();

        // If no inventory_transaction records found in range, fall back to inventory_service_type (estimates per service)
        if ($items->isEmpty()) {
            $items = InventoryItem::query()
                ->selectRaw(
                    'inventory_items.id, inventory_items.name, inventory_items.quantity as remaining_quantity, laundry_transactions.branch_id, branches.name as branch_name, SUM(inventory_service_type.quantity) as total_quantity'
                )
                ->join('inventory_service_type', 'inventory_items.id', '=', 'inventory_service_type.inventory_id')
                ->join('laundry_transactions', 'inventory_service_type.service_type_id', '=', 'laundry_transactions.service_type_id')
                ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
                ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
                ->whereNotNull('laundry_transactions.customer_id')
                ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
                ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
                ->groupBy('inventory_items.id', 'inventory_items.name', 'inventory_items.quantity', 'laundry_transactions.branch_id', 'branches.name')
                ->orderByDesc('total_quantity')
                ->take(5)
                ;
            try {
                Log::debug('getMostUsedItems - fallback inventory query', [
                    'sql' => InventoryItem::query()
                        ->selectRaw(
                            'inventory_items.id, inventory_items.name, inventory_items.quantity as remaining_quantity, laundry_transactions.branch_id, branches.name as branch_name, SUM(inventory_service_type.quantity) as total_quantity'
                        )
                        ->join('inventory_service_type', 'inventory_items.id', '=', 'inventory_service_type.inventory_id')
                        ->join('laundry_transactions', 'inventory_service_type.service_type_id', '=', 'laundry_transactions.service_type_id')
                        ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
                        ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
                        ->toSql(),
                ]);
            } catch (\Exception $e) {
                Log::debug('getMostUsedItems - could not log fallback inventory query: ' . $e->getMessage());
            }
            $items = InventoryItem::query()
                ->selectRaw(
                    'inventory_items.id, inventory_items.name, inventory_items.quantity as remaining_quantity, laundry_transactions.branch_id, branches.name as branch_name, SUM(inventory_service_type.quantity) as total_quantity'
                )
                ->join('inventory_service_type', 'inventory_items.id', '=', 'inventory_service_type.inventory_id')
                ->join('laundry_transactions', 'inventory_service_type.service_type_id', '=', 'laundry_transactions.service_type_id')
                ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
                ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
                ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
                ->groupBy('inventory_items.id', 'inventory_items.name', 'inventory_items.quantity', 'laundry_transactions.branch_id', 'branches.name')
                ->orderByDesc('total_quantity')
                ->take(5)
                ->get();
        }

        return $items->map(function ($item) {
            return [
                'name' => $item->name,
                'branch_id' => $item->branch_id,
                'branch' => (object) ['name' => $item->branch_name],
                'label' => ($item->name ?: 'Unknown Item') . ' (' . ($item->branch_name ?: 'Unknown Branch') . ')',
                'total_quantity' => $item->total_quantity,
                'remaining_quantity' => $item->remaining_quantity,
            ];
        });
    }

    protected function getRepeatCustomers(Request $request, $user, $startDate, $endDate, $branchId)
    {
        $perPage = 10;
        $page = $request->input('repeat_page', 1);

        $query = LaundryTransaction::query()
            ->selectRaw('customers.phone, COALESCE(customers.name, "Unknown") as customer_name, COUNT(*) as tx_count, branches.name as branch_name')
            ->join('customers', 'laundry_transactions.customer_id', '=', 'customers.id')
            ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->whereNotNull('laundry_transactions.customer_id')
            ->groupBy('customers.phone', 'customers.name', 'branches.name')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('laundry_transactions.created_at') // qualify to avoid ambiguous column
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id));

        // Build LengthAwarePaginator manually
        $total = $query->get()->count();
        $results = $query->forPage($page, $perPage)->get();

        return new \Illuminate\Pagination\LengthAwarePaginator($results, $total, $perPage, $page, ['path' => url()->current(), 'pageName' => 'repeat_page']);
    }

    protected function getCanceledTransactions($user, $startDate, $endDate, $branchId)
    {
        return LaundryTransaction::query()
            ->selectRaw('
                laundry_transactions.branch_id,
                branches.name as branch_name,
                COUNT(*) as transaction_count
            ')
            ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->where('laundry_transactions.status', 'Canceled')
            ->whereNotNull('laundry_transactions.customer_id')
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
            ->groupBy('laundry_transactions.branch_id', 'branches.name')
            ->orderByDesc('transaction_count')
            ->get()
            ->map(function ($transaction) {
                return [
                    'branch_id' => $transaction->branch_id,
                    'branch_name' => $transaction->branch_name ?: 'Unknown Branch',
                    'transaction_count' => $transaction->transaction_count,
                ];
            });
    }

    protected function getCustomerRetentionRate($user, $startDate, $endDate, $branchId)
    {
        $totalCustomers = LaundryTransaction::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('customer_id')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('branch_id', $user->branch_id))
            ->distinct('customer_id')
            ->count('customer_id');

        $repeatCustomers = LaundryTransaction::query()
            ->selectRaw('customer_id')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('customer_id')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('branch_id', $user->branch_id))
            ->groupBy('customer_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        return [
            'retention_rate' => $totalCustomers > 0 ? ($repeatCustomers / $totalCustomers * 100) : 0,
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
        ];
    }

    protected function getRevenuePerCustomer($user, $startDate, $endDate, $branchId)
    {
        return LaundryTransaction::query()
            ->selectRaw('
                laundry_transactions.branch_id,
                branches.name as branch_name,
                COUNT(DISTINCT laundry_transactions.customer_id) as unique_customers,
                SUM(laundry_transactions.amount) as total_revenue
            ')
            ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->whereNotNull('laundry_transactions.customer_id')
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
            ->groupBy('laundry_transactions.branch_id', 'branches.name')
            ->get()
            ->map(function ($item) {
                return [
                    'branch_id' => $item->branch_id,
                    'branch_name' => $item->branch_name ?: 'Unknown Branch',
                    'unique_customers' => $item->unique_customers,
                    'total_revenue' => $item->total_revenue,
                    'revenue_per_customer' => $item->unique_customers > 0 ? ($item->total_revenue / $item->unique_customers) : 0,
                ];
            });
    }

    protected function getLoyaltyPointsStats($user, $startDate, $endDate, $branchId)
    {
        return Customer::query()
            ->selectRaw('
                customers.id,
                COALESCE(customers.name, "Unknown Customer") as customer_name,
                COALESCE(customers.phone, "N/A") as phone,
                customers.loyalty_points,
                COUNT(laundry_transactions.id) as transaction_count
            ')
            ->leftJoin('laundry_transactions', 'customers.id', '=', 'laundry_transactions.customer_id')
            ->leftJoin('branches', 'laundry_transactions.branch_id', '=', 'branches.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
            ->groupBy('customers.id', 'customers.name', 'customers.phone', 'customers.loyalty_points')
            ->orderByDesc('loyalty_points')
            ->take(5)
            ->get()
            ->map(function ($customer) {
                return [
                    'label' => ($customer->customer_name ?: 'Unknown Customer') . ' (' . ($customer->phone ?: 'N/A') . ')',
                    'loyalty_points' => $customer->loyalty_points ?: 0,
                    'transaction_count' => $customer->transaction_count,
                ];
            });
    }

    protected function getHighValueCustomers($user, $startDate, $endDate, $branchId)
    {
        return LaundryTransaction::query()
            ->selectRaw('
                customers.id,
                COALESCE(customers.name, "Unknown Customer") as customer_name,
                COALESCE(customers.phone, "N/A") as phone,
                SUM(laundry_transactions.amount) as total_spent
            ')
            ->join('customers', 'laundry_transactions.customer_id', '=', 'customers.id')
            ->whereBetween('laundry_transactions.created_at', [$startDate, $endDate])
            ->whereNotNull('laundry_transactions.customer_id')
            ->when($branchId, fn($q) => $q->where('laundry_transactions.branch_id', $branchId))
            ->when($user->role === 'staff' && !$branchId, fn($q) => $q->where('laundry_transactions.branch_id', $user->branch_id))
            ->groupBy('customers.id', 'customers.name', 'customers.phone')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get()
            ->map(function ($customer) {
                return [
                    'label' => ($customer->customer_name ?: 'Unknown Customer') . ' (' . ($customer->phone ?: 'N/A') . ')',
                    'total_spent' => $customer->total_spent,
                ];
            });
    }

    protected function getSuggestions($data)
{
    $suggestions = [];
    $startDate = $data['startDate'];
    $endDate = $data['endDate'];
    $granularity = $data['granularity'];
    $stats = $this->getStats(LaundryTransaction::query()
        ->whereBetween('created_at', [$startDate, $endDate])
        ->whereNotNull('customer_id')
    );
    $holidays = $this->getPhilippineHolidays($startDate->year);
    $user = $data['user'];
    $branchId = $data['branchId'];

    // Revenue Trends Suggestions
    $revenueTrends = $data['revenueTrends'];
    $suggestions['revenueTrends'] = [];
    $totalSales = $revenueTrends->sum('total_sales');
    $averageDailySales = $revenueTrends->avg('total_sales') ?: 1; // Avoid division by zero
    $highSalesPeriods = $revenueTrends->filter(function ($period) use ($averageDailySales) {
        return $period['total_sales'] > $averageDailySales * 1.5;
    });

    if ($totalSales == 0) {
        $suggestions['revenueTrends'][] = "No revenue data available from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Ensure transactions are recorded correctly or extend the date range.";
    } else {
        foreach ($highSalesPeriods as $period) {
            $periodKey = $period[$granularity];
            $periodDate = Carbon::parse($periodKey);
            $isHoliday = $holidays->firstWhere('date', $periodKey) ?:
                         ($granularity === 'monthly' ? $holidays->where('date', '>=', $periodDate->startOfMonth()->format('Y-m-d'))
                                                    ->where('date', '<=', $periodDate->endOfMonth()->format('Y-m-d'))->first() : null);

            // Analyze service types for this period
            $periodStats = $granularity === 'monthly'
                ? $stats->where('month', $periodKey)
                : $stats->where('date', $periodKey);
            $topServices = $periodStats->groupBy('service_type_id')
                ->map(function ($group) {
                    return [
                        'service_name' => $group->first()->serviceType->name ?? 'Unknown Service',
                        'total_sales' => $group->sum('total_sales'),
                        'transaction_count' => $group->sum('transaction_count'),
                    ];
                })->sortByDesc('total_sales')->take(2);

            // Analyze repeat customers for this period
            $periodTransactions = LaundryTransaction::query()
                ->whereBetween('created_at', $granularity === 'monthly'
                    ? [$periodDate->startOfMonth(), $periodDate->endOfMonth()]
                    : [$periodDate->startOfDay(), $periodDate->endOfDay()])
                ->whereNotNull('customer_id')
                ->get();
            $customerCounts = $periodTransactions->groupBy('customer_id')
                ->map->count()
                ->filter(function ($count) {
                    return $count > 1;
                });
            $repeatCustomerRatio = $periodTransactions->count() > 0
                ? ($customerCounts->count() / $periodTransactions->unique('customer_id')->count()) * 100
                : 0;

            // Build suggestion
            $suggestion = "High sales (₱" . number_format($period['total_sales'], 2) . ") in {$periodKey} from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}.";
            if ($isHoliday) {
                $suggestion .= " This aligns with {$isHoliday['name']} ({$isHoliday['date']}). Holiday demand likely drove sales.";
            }
            if ($topServices->isNotEmpty()) {
                $suggestion .= " Top services: " . $topServices->pluck('service_name')->implode(', ') . " (contributing ₱" . number_format($topServices->sum('total_sales'), 2) . ").";
            }
            if ($repeatCustomerRatio > 30) {
                $suggestion .= " Repeat customers made up " . number_format($repeatCustomerRatio, 2) . "% of transactions. Loyalty may have boosted sales.";
            }
            $suggestion .= " Replicate successful strategies (e.g., holiday promotions, popular services) for upcoming holidays like " . ($holidays->where('date', '>', $endDate->format('Y-m-d'))->first()['name'] ?? 'Christmas Day') . ".";
            $suggestions['revenueTrends'][] = $suggestion;
        }

        if ($revenueTrends->count() > 1) {
            $firstPeriod = $revenueTrends->first();
            $lastPeriod = $revenueTrends->last();
            $firstPeriodSales = $firstPeriod['total_sales'];
            $lastPeriodSales = $lastPeriod['total_sales'];
            $growth = $firstPeriodSales > 0 ? (($lastPeriodSales - $firstPeriodSales) / $firstPeriodSales * 100) : ($lastPeriodSales > 0 ? 100 : 0);
            if ($growth < -10) {
                $suggestions['revenueTrends'][] = "Revenue declined by " . number_format(abs($growth), 2) . "% from {$firstPeriod[$granularity]} to {$lastPeriod[$granularity]}. Investigate potential causes like reduced customer visits, service issues, or lack of promotions.";
            } elseif ($growth > 10) {
                $suggestions['revenueTrends'][] = "Revenue increased by " . number_format($growth, 2) . "% from {$firstPeriod[$granularity]} to {$lastPeriod[$granularity]}. Identify and continue strategies driving this growth, such as successful promotions or high-demand services.";
            }
        }
        $lowSalesPeriods = $revenueTrends->filter(function ($period) use ($averageDailySales) {
            return $period['total_sales'] < $averageDailySales * 0.5;
        });
        if ($lowSalesPeriods->isNotEmpty()) {
            $suggestions['revenueTrends'][] = "Low sales detected in " . $lowSalesPeriods->pluck($granularity)->implode(', ') . " from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Launch targeted promotions (e.g., discounts, social media campaigns) to boost revenue in these periods.";
        }
        $suggestions['revenueTrends'][] = "Plan promotions for upcoming holidays (e.g., " . ($holidays->where('date', '>', $endDate->format('Y-m-d'))->first()['name'] ?? 'Christmas Day') . ") to capitalize on seasonal demand.";
    }

    // Service Type Breakdown Suggestions
    $serviceStats = $data['serviceStats'];
    $suggestions['serviceStats'] = [];
    if ($serviceStats->isEmpty()) {
        $suggestions['serviceStats'][] = "No service data available. Ensure services are assigned to transactions.";
    } else {
        $topService = $serviceStats->sortByDesc('transaction_count')->first();
        if ($topService && $topService['transaction_count'] > $serviceStats->avg('transaction_count') * 1.5) {
            $suggestions['serviceStats'][] = "Service '{$topService['serviceType']->name}' is highly popular ({$topService['transaction_count']} transactions). Promote this service further or bundle it with complementary services to increase sales.";
        }
        $lowServices = $serviceStats->sortBy('transaction_count')->take(2);
        foreach ($lowServices as $service) {
            if ($service['transaction_count'] < $serviceStats->avg('transaction_count') * 0.5) {
                $suggestions['serviceStats'][] = "Service '{$service['serviceType']->name}' has low demand ({$service['transaction_count']} transactions). Launch marketing campaigns, offer discounts, or train staff to promote this service.";
            }
        }
        // Upsell opportunities
        $highValueServices = $serviceStats->filter(function ($service) use ($serviceStats) {
            return $service['revenue_per_transaction'] > $serviceStats->avg('revenue_per_transaction') * 1.5 && $service['transaction_count'] < $serviceStats->avg('transaction_count') * 0.5;
        });
        foreach ($highValueServices as $service) {
            $suggestions['serviceStats'][] = "Service '{$service['serviceType']->name}' has high revenue per transaction (₱" . number_format($service['revenue_per_transaction'], 2) . ") but low volume ({$service['transaction_count']} transactions). Upsell this service to existing customers or bundle it with popular services.";
        }
        // Service-specific sales driver analysis
        foreach ($highSalesPeriods as $period) {
            $periodStats = $granularity === 'monthly'
                ? $stats->where('month', $period[$granularity])
                : $stats->where('date', $period[$granularity]);
            $topServiceInPeriod = $periodStats->groupBy('service_type_id')
                ->map(function ($group) {
                    return [
                        'service_name' => $group->first()->serviceType->name ?? 'Unknown Service',
                        'total_sales' => $group->sum('total_sales'),
                    ];
                })->sortByDesc('total_sales')->first();
            if ($topServiceInPeriod) {
                $suggestions['serviceStats'][] = "In {$period[$granularity]} from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}, '{$topServiceInPeriod['service_name']}' drove significant sales (₱" . number_format($topServiceInPeriod['total_sales'], 2) . "). Promote this service in similar high-demand periods.";
            }
        }
    }

    // Branch Revenue Comparison Suggestions
    $branchStats = $data['branchStats'];
    $suggestions['branchStats'] = [];
    if ($branchStats->isEmpty()) {
        $suggestions['branchStats'][] = "No branch revenue data available. Check branch assignments in transactions.";
    } else {
        $topBranch = $branchStats->sortByDesc('total_revenue')->first();
        if ($topBranch && $topBranch['total_revenue'] > $branchStats->avg('total_revenue') * 1.5) {
            $branchPeriodStats = $stats->where('branch_id', $topBranch['branch_id']);
            $topBranchServices = $branchPeriodStats->groupBy('service_type_id')
                ->map(function ($group) {
                    return [
                        'service_name' => $group->first()->serviceType->name ?? 'Unknown Service',
                        'total_sales' => $group->sum('total_sales'),
                    ];
                })->sortByDesc('total_sales')->take(2);
            $suggestion = "Branch '{$topBranch['branch']['name']}' outperformed others with ₱" . number_format($topBranch['total_revenue'], 2) . " from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}.";
            if ($topBranchServices->isNotEmpty()) {
                $suggestion .= " Top services: " . $topBranchServices->pluck('service_name')->implode(', ') . " (₱" . number_format($topBranchServices->sum('total_sales'), 2) . ").";
            }
            $suggestion .= " Organize training to share its best practices with other branches.";
            $suggestions['branchStats'][] = $suggestion;
        }
        foreach ($branchStats as $branch) {
            if ($branch['revenue_change'] < -10) {
                $suggestions['branchStats'][] = "Branch '{$branch['branch']['name']}' saw a revenue drop of " . number_format(abs($branch['revenue_change']), 2) . "% from {$startDate->copy()->subMonth()->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Investigate operational issues, customer feedback, or lack of local marketing.";
            }
        }
        $lowBranches = $branchStats->sortBy('total_revenue')->take(2);
        if ($lowBranches->count() > 1) {
            $suggestions['branchStats'][] = "Branches " . $lowBranches->pluck('branch.name')->implode(' and ') . " have the lowest revenue from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Consider cross-branch training with top performers or targeted local marketing.";
        }
    }

    // Transaction Status Overview Suggestions
    $statusStats = $data['statusStats'];
    $suggestions['statusStats'] = [];
    if ($statusStats->isEmpty()) {
        $suggestions['statusStats'][] = "No transaction status data available. Ensure transaction statuses are updated.";
    } else {
        $totalTransactions = $statusStats->sum('count');
        $canceled = $statusStats->firstWhere('status', 'Canceled');
        $canceledCount = $canceled ? $canceled['count'] : 0;
        if ($canceledCount > $totalTransactions * 0.1) {
            $suggestions['statusStats'][] = "High cancellation rate (" . number_format($canceledCount / $totalTransactions * 100, 2) . "%). Survey customers to identify reasons (e.g., pricing, delays) and address them to reduce cancellations.";
        }
        $pending = $statusStats->firstWhere('status', 'Pending');
        if ($pending && $pending['count'] > $totalTransactions * 0.3) {
            $suggestions['statusStats'][] = "High pending transactions (" . number_format($pending['count'] / $totalTransactions * 100, 2) . "%). Streamline operations (e.g., automate status updates, increase staff) to improve turnaround time.";
        }
    }

    // Customer Retention Rate Suggestions
    $customerRetention = $data['customerRetention'];
    $suggestions['customerRetention'] = [];
    if ($customerRetention['total_customers'] == 0) {
        $suggestions['customerRetention'][] = "No customer data available. Encourage customer registration through incentives like loyalty points.";
    } else {
        $retentionRate = $customerRetention['retention_rate'];
        if ($retentionRate < 20) {
            $suggestions['customerRetention'][] = "Low retention rate (" . number_format($retentionRate, 2) . "%). Introduce tiered loyalty rewards, referral bonuses, or personalized offers to encourage repeat visits.";
        } elseif ($retentionRate > 50) {
            $suggestions['customerRetention'][] = "Strong retention rate (" . number_format($retentionRate, 2) . "%). Launch bonus points events or exclusive offers to further engage loyal customers.";
        } else {
            $suggestions['customerRetention'][] = "Moderate retention rate (" . number_format($retentionRate, 2) . "%). Increase loyalty program visibility through email campaigns, social media, or in-store signage.";
        }
    }

    // Top Inventory Items Used Suggestions
    $mostUsedItems = $data['mostUsedItems'];
    $suggestions['mostUsedItems'] = [];
    if ($mostUsedItems->isEmpty()) {
        $suggestions['mostUsedItems'][] = "No inventory usage data available. Ensure inventory items are linked to services.";
    } else {
        $topItem = $mostUsedItems->first();
        if ($topItem && $topItem['total_quantity'] > $mostUsedItems->avg('total_quantity') * 1.5) {
            $suggestions['mostUsedItems'][] = "Item '{$topItem['label']}' is heavily used ({$topItem['total_quantity']} units). Ensure sufficient stock to avoid shortages.";
            if ($topItem['remaining_quantity'] < $topItem['total_quantity'] * 0.2) {
                $suggestions['mostUsedItems'][] = "Item '{$topItem['label']}' has low remaining stock ({$topItem['remaining_quantity']} units). Reorder immediately to prevent stockouts.";
            }
        }
        $lowItems = $mostUsedItems->sortBy('total_quantity')->take(2);
        foreach ($lowItems as $item) {
            if ($item['total_quantity'] < $mostUsedItems->avg('total_quantity') * 0.5) {
                $suggestions['mostUsedItems'][] = "Item '{$item['label']}' has low usage ({$item['total_quantity']} units). Review its necessity or promote services using this item to reduce waste.";
            }
        }
        foreach ($highSalesPeriods as $period) {
            $periodItems = InventoryItem::query()
                ->selectRaw('inventory_items.name, SUM(inventory_service_type.quantity) as total_quantity')
                ->join('inventory_service_type', 'inventory_items.id', '=', 'inventory_service_type.inventory_id')
                ->join('laundry_transactions', 'inventory_service_type.service_type_id', '=', 'laundry_transactions.service_type_id')
                ->whereBetween('laundry_transactions.created_at', $granularity === 'monthly'
                    ? [Carbon::parse($period[$granularity])->startOfMonth(), Carbon::parse($period[$granularity])->endOfMonth()]
                    : [Carbon::parse($period[$granularity])->startOfDay(), Carbon::parse($period[$granularity])->endOfDay()])
                ->groupBy('inventory_items.name')
                ->orderByDesc('total_quantity')
                ->take(2)
                ->get();
            if ($periodItems->isNotEmpty()) {
                $suggestions['mostUsedItems'][] = "In {$period[$granularity]} from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}, top inventory items used: " . $periodItems->pluck('name')->implode(', ') . " (total " . number_format($periodItems->sum('total_quantity'), 2) . " units). Stock up for similar high-demand periods.";
            }
        }
    }

    // Revenue per Customer Suggestions
    $revenuePerCustomer = $data['revenuePerCustomer'];
    $suggestions['revenuePerCustomer'] = [];
    if ($revenuePerCustomer->isEmpty()) {
        $suggestions['revenuePerCustomer'][] = "No revenue per customer data available. Ensure customer data is linked to transactions.";
    } else {
        $topBranch = $revenuePerCustomer->sortByDesc('revenue_per_customer')->first();
        if ($topBranch && $topBranch['revenue_per_customer'] > $revenuePerCustomer->avg('revenue_per_customer') * 1.5) {
            $suggestions['revenuePerCustomer'][] = "Branch '{$topBranch['branch_name']}' has high revenue per customer (₱" . number_format($topBranch['revenue_per_customer'], 2) . ") from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Replicate its customer engagement strategies, such as upselling or personalized service.";
        }
        $lowBranch = $revenuePerCustomer->sortBy('revenue_per_customer')->first();
        if ($lowBranch && $lowBranch['revenue_per_customer'] < $revenuePerCustomer->avg('revenue_per_customer') * 0.5) {
            $suggestions['revenuePerCustomer'][] = "Branch '{$lowBranch['branch_name']}' has low revenue per customer (₱" . number_format($lowBranch['revenue_per_customer'], 2) . ") from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Train staff to upsell higher-value services or improve customer experience.";
        }
    }

    // Canceled Transactions Suggestions
    $canceledTransactions = $data['canceledTransactions'];
    $suggestions['canceledTransactions'] = [];
    if ($canceledTransactions->isEmpty()) {
        $suggestions['canceledTransactions'][] = "No canceled transactions recorded. Maintain high service quality to keep cancellations low.";
    } else {
        $highCancelBranch = $canceledTransactions->sortByDesc('transaction_count')->first();
        if ($highCancelBranch && $highCancelBranch['transaction_count'] > $canceledTransactions->avg('transaction_count') * 1.5) {
            $suggestions['canceledTransactions'][] = "Branch '{$highCancelBranch['branch_name']}' has high cancellations ({$highCancelBranch['transaction_count']}) from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Collect customer feedback to identify issues (e.g., delays, pricing) and train staff to address them.";
        }
    }

    // Repeat Customers Suggestions
    $repeatCustomers = $data['repeatCustomers'];
    $customerRetention = $data['customerRetention'];
    $loyaltyPointsStats = $data['loyaltyPointsStats'];
    $suggestions['repeatCustomers'] = [];
    if ($repeatCustomers->isEmpty()) {
        $suggestions['repeatCustomers'][] = "No repeat customers found. Introduce incentives like bonus points for frequent visits or referral rewards to boost retention.";
    } else {
        $topCustomer = $repeatCustomers->sortByDesc('tx_count')->first();
        if ($topCustomer && $topCustomer['tx_count'] > $repeatCustomers->avg('tx_count') * 1.3) {
            $suggestions['repeatCustomers'][] = "Customer '{$topCustomer['customer_name']}' is highly loyal with {$topCustomer['tx_count']} transactions at {$topCustomer['branch_name']} from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Offer personalized rewards, such as exclusive discounts or priority services, to maintain their loyalty.";
        }
        $branchCounts = $repeatCustomers->groupBy('branch_name')->map->count();
        $dominantBranch = $branchCounts->sortDesc()->keys()->first();
        if ($dominantBranch && $branchCounts[$dominantBranch] > $repeatCustomers->count() * 0.5) {
            $suggestions['repeatCustomers'][] = "Most repeat customers ({$branchCounts[$dominantBranch]} of {$repeatCustomers->count()}) visit {$dominantBranch}. Host branch-specific loyalty events or promotions to further boost retention.";
        }
        $lowRepeatCustomers = $repeatCustomers->where('tx_count', '<=', $repeatCustomers->avg('tx_count') * 0.7);
        if ($lowRepeatCustomers->count() > 0) {
            $suggestions['repeatCustomers'][] = "Some repeat customers (e.g., {$lowRepeatCustomers->first()['customer_name']}) have low transaction counts (≤ " . floor($repeatCustomers->avg('tx_count') * 0.7) . "). Target them with email reminders or loyalty program promotions to increase visit frequency.";
        }
        if ($customerRetention['retention_rate'] < 20 && $repeatCustomers->count() > 0) {
            $suggestions['repeatCustomers'][] = "Despite having repeat customers, the retention rate is low (" . number_format($customerRetention['retention_rate'], 2) . "%). Offer double points days or exclusive offers to convert one-time customers into repeat customers.";
        }
        if ($loyaltyPointsStats->isNotEmpty()) {
            $topLoyaltyCustomer = $loyaltyPointsStats->sortByDesc('loyalty_points')->first();
            $matchingRepeatCustomer = $repeatCustomers->firstWhere('phone', optional($topLoyaltyCustomer)['label']);
            if ($matchingRepeatCustomer && $topLoyaltyCustomer['loyalty_points'] > $loyaltyPointsStats->avg('loyalty_points') * 1.3) {
                $suggestions['repeatCustomers'][] = "Customer '{$topLoyaltyCustomer['label']}' is both a repeat customer and has high loyalty points ({$topLoyaltyCustomer['loyalty_points']}). Offer redeemable rewards or VIP perks to enhance their experience.";
            }
        }
        $suggestions['repeatCustomers'][] = "Engage repeat customers with personalized thank-you emails or social media shoutouts to strengthen loyalty and encourage referrals.";
    }

    // Loyalty Points Suggestions
    $suggestions['loyaltyPointsStats'] = [];
    if ($loyaltyPointsStats->isEmpty()) {
        $suggestions['loyaltyPointsStats'][] = "No loyalty points data available. Promote the loyalty program to encourage point accumulation.";
    } else {
        $topCustomer = $loyaltyPointsStats->sortByDesc('loyalty_points')->first();
        if ($topCustomer && $topCustomer['loyalty_points'] > $loyaltyPointsStats->avg('loyalty_points') * 1.5) {
            $suggestions['loyaltyPointsStats'][] = "Customer '{$topCustomer['label']}' has high loyalty points ({$topCustomer['loyalty_points']}). Offer exclusive rewards or redemption options to retain their loyalty.";
        }
        $lowPoints = $loyaltyPointsStats->sortBy('loyalty_points')->first();
        if ($lowPoints && $lowPoints['loyalty_points'] < $loyaltyPointsStats->avg('loyalty_points') * 0.5) {
            $suggestions['loyaltyPointsStats'][] = "Customer '{$lowPoints['label']}' has low loyalty points ({$lowPoints['loyalty_points']}). Send targeted promotions or bonus point offers to encourage more transactions.";
        }
        $suggestions['loyaltyPointsStats'][] = "Boost loyalty program participation through social media campaigns or in-store signage.";
    }

    // High-Value Customers Suggestions
    $highValueCustomers = $this->getHighValueCustomers($user, $startDate, $endDate, $branchId);
    $suggestions['highValueCustomers'] = [];
    if ($highValueCustomers->isEmpty()) {
        $suggestions['highValueCustomers'][] = "No high-value customer data available. Encourage higher spending through upselling or premium service offerings.";
    } else {
        $topCustomer = $highValueCustomers->first();
        if ($topCustomer && $topCustomer['total_spent'] > $highValueCustomers->avg('total_spent') * 1.5) {
            $suggestions['highValueCustomers'][] = "Customer '{$topCustomer['label']}' spent ₱" . number_format($topCustomer['total_spent'], 2) . " from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}. Create a VIP program with exclusive perks to retain high-value customers like them.";
        }
        $suggestions['highValueCustomers'][] = "Target high-value customers with personalized marketing (e.g., email offers, loyalty rewards) to maintain their engagement.";
    }

    // Marketing and Outreach Suggestions
    $suggestions['marketingOutreach'] = [];
    if ($customerRetention['total_customers'] < 50) {
        $suggestions['marketingOutreach'][] = "Low customer base ({$customerRetention['total_customers']} customers). Launch digital marketing campaigns (e.g., social media ads, Google Ads) or host community events to attract new customers.";
    }
    $suggestions['marketingOutreach'][] = "Leverage social media platforms like Facebook or Instagram to promote popular services and loyalty programs, targeting local customers.";

    return $suggestions;
}

    protected function prepareAnalyticsData(Request $request)
    {
        try {
            $user = Auth::user();
            [$query, $startDate, $endDate, $branchId, $granularity, $serviceLimit] = $this->getBaseQuery($request, $user);
            $stats = $this->getStats($query);

            $statusStats = $this->getStatusStats($stats)->map(function ($stat) {
                $backgroundColors = [
                    'Pending' => 'rgba(255, 206, 86, 0.8)', // Yellow
                    'Finished' => 'rgba(255, 159, 64, 0.8)', // Orange
                    'Delivered' => 'rgba(75, 192, 192, 0.8)', // Green
                    'Picked Up' => 'rgba(54, 162, 235, 0.8)', // Blue
                    'Canceled' => 'rgba(220, 53, 69, 0.8)', // Red
                ];
                $borderColors = [
                    'Pending' => 'rgba(255, 206, 86, 1)',
                    'Finished' => 'rgba(255, 159, 64, 1)',
                    'Delivered' => 'rgba(75, 192, 192, 1)',
                    'Picked Up' => 'rgba(54, 162, 235, 1)',
                    'Canceled' => 'rgba(220, 53, 69, 1)',
                ];
                return [
                    'status' => $stat['status'],
                    'count' => $stat['count'],
                    'backgroundColor' => $backgroundColors[$stat['status']] ?? 'rgba(108, 117, 125, 0.8)',
                    'borderColor' => $borderColors[$stat['status']] ?? 'rgba(108, 117, 125, 1)',
                ];
            });

            $data = [
                'user' => $user,
                'revenueTrends' => $this->getRevenueTrends($stats, $granularity),
                'branchRevenueTrends' => $this->getBranchRevenueTrends($stats, $granularity),
                'serviceStats' => $this->getServiceStats($stats, $serviceLimit),
                'branchStats' => $this->getBranchStats($stats, $startDate, $endDate, $user, $branchId),
                'statusStats' => $statusStats,
                'mostUsedItems' => $this->getMostUsedItems($user, $startDate, $endDate, $branchId),
                'repeatCustomers' => $this->getRepeatCustomers($request, $user, $startDate, $endDate, $branchId),
                'canceledTransactions' => $this->getCanceledTransactions($user, $startDate, $endDate, $branchId),
                'customerRetention' => $this->getCustomerRetentionRate($user, $startDate, $endDate, $branchId),
                'revenuePerCustomer' => $this->getRevenuePerCustomer($user, $startDate, $endDate, $branchId),
                'loyaltyPointsStats' => $this->getLoyaltyPointsStats($user, $startDate, $endDate, $branchId),
                'startDate' => $startDate,
                'endDate' => $endDate,
                'branchId' => $branchId,
                'granularity' => $granularity,
                'serviceLimit' => $serviceLimit,
            ];

            // Add logging for debugging
            Log::debug('Analytics Data Prepared', [
                'revenueTrends_count' => $data['revenueTrends']->count(),
                'branchRevenueTrends_count' => $data['branchRevenueTrends']->count(),
                'serviceStats_count' => $data['serviceStats']->count(),
                'branchStats_count' => $data['branchStats']->count(),
                'statusStats_count' => $data['statusStats']->count(),
                'mostUsedItems_count' => $data['mostUsedItems']->count(),
                'repeatCustomers_count' => $data['repeatCustomers']->count(),
                'canceledTransactions_count' => $data['canceledTransactions']->count(),
                'customerRetention' => $data['customerRetention'],
                'revenuePerCustomer_count' => $data['revenuePerCustomer']->count(),
                'loyaltyPointsStats_count' => $data['loyaltyPointsStats']->count(),
            ]);

            $data['suggestions'] = $this->getSuggestions($data);

            return $data;
        } catch (\Exception $e) {
            Log::error('Error preparing analytics data: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return ['error' => 'Failed to load analytics data'];
        }
    }

    public function index(Request $request)
    {
        $data = $this->prepareAnalyticsData($request);
        Log::debug('Analytics data', [
            'repeat_customers_count' => $data['repeatCustomers']->count(),
            'most_used_items_count' => $data['mostUsedItems']->count(),
            'canceled_transactions_count' => $data['canceledTransactions']->count(),
            'loyalty_points_stats_count' => $data['loyaltyPointsStats']->count(),
            'repeat_customers' => $data['repeatCustomers'],
            'suggestions' => $data['suggestions'],
        ]);
        return view('analytics.index', $data);
    }

    public function customerAnalytics(Request $request)
    {
        return $this->index($request);
    }

    public function export(Request $request)
    {
        $data = $this->prepareAnalyticsData($request);
        extract($data);

        $filename = 'analytics_report_' . now()->format('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['Revenue Trends']);
        fputcsv($handle, [ucfirst($granularity) . ' Period', 'Total Orders', 'Total Sales (₱)']);
        foreach ($revenueTrends as $sale) {
            fputcsv($handle, [$sale[$granularity], $sale['total_orders'], number_format($sale['total_sales'], 2)]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Service Type Statistics']);
        fputcsv($handle, ['Service Type', 'Transaction Count', 'Total Revenue (₱)']);
        foreach ($serviceStats as $stat) {
            fputcsv($handle, [$stat['serviceType']->name, $stat['transaction_count'], number_format($stat['total_revenue'], 2)]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Branch Revenue Statistics']);
        fputcsv($handle, ['Branch', 'Current Month Revenue (₱)', 'Previous Month Revenue (₱)', 'Change (%)']);
        foreach ($branchStats as $stat) {
            fputcsv($handle, [$stat['branch']->name, number_format($stat['total_revenue'], 2), number_format($stat['previous_revenue'], 2), number_format($stat['revenue_change'], 2)]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Transaction Status Distribution']);
        fputcsv($handle, ['Status', 'Count']);
        foreach ($statusStats as $stat) {
            fputcsv($handle, [$stat['status'], $stat['count']]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Canceled Transactions']);
        fputcsv($handle, ['Branch', 'Transaction Count']);
        foreach ($canceledTransactions as $transaction) {
            fputcsv($handle, [
                $transaction['branch_name'],
                $transaction['transaction_count'],
            ]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Most Used Inventory Items']);
        fputcsv($handle, ['Item Name (Branch)', 'Total Quantity Used']);
        foreach ($mostUsedItems as $item) {
            fputcsv($handle, [$item['label'], number_format($item['total_quantity'], 2)]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Repeat Customers']);
        fputcsv($handle, ['Customer Name', 'Phone', 'Branch', 'Transaction Count']);
        foreach ($repeatCustomers as $customer) {
            fputcsv($handle, [
                $customer['customer_name'] ?: 'Unknown Customer',
                $customer['phone'] ?: 'N/A',
                $customer['branch_name'],
                $customer['tx_count'],
            ]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Customer Retention Rate']);
        fputcsv($handle, ['Total Customers', 'Repeat Customers', 'Retention Rate (%)']);
        fputcsv($handle, [
            $customerRetention['total_customers'],
            $customerRetention['repeat_customers'],
            number_format($customerRetention['retention_rate'], 2),
        ]);
        fputcsv($handle, []);

        fputcsv($handle, ['Revenue per Customer']);
        fputcsv($handle, ['Branch', 'Unique Customers', 'Total Revenue (₱)', 'Revenue per Customer (₱)']);
        foreach ($revenuePerCustomer as $item) {
            fputcsv($handle, [
                $item['branch_name'],
                $item['unique_customers'],
                number_format($item['total_revenue'], 2),
                number_format($item['revenue_per_customer'], 2),
            ]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['Top Customers by Loyalty Points']);
        fputcsv($handle, ['Customer Name (Phone)', 'Loyalty Points', 'Transaction Count']);
        foreach ($loyaltyPointsStats as $customer) {
            fputcsv($handle, [
                $customer['label'],
                $customer['loyalty_points'],
                $customer['transaction_count'],
            ]);
        }
        fputcsv($handle, []);

        fputcsv($handle, ['High-Value Customers']);
        fputcsv($handle, ['Customer Name (Phone)', 'Total Spent (₱)']);
        $highValueCustomers = $this->getHighValueCustomers($user, $startDate, $endDate, $branchId);
        foreach ($highValueCustomers as $customer) {
            fputcsv($handle, [
                $customer['label'],
                number_format($customer['total_spent'], 2),
            ]);
        }

        fclose($handle);
        exit;
    }

    public function exportPdf(Request $request)
    {
        $data = $this->prepareAnalyticsData($request);
        $pdf = Pdf::loadView('analytics.pdf', $data);
        $filename = 'analytics_report_' . now()->format('Y-m-d_His') . '.pdf';
        return $pdf->download($filename);
    }

    protected function getBranchRevenueTrends($stats, $granularity)
    {
        $groupBy = $granularity === 'monthly' ? 'month' : 'date';
        $branches = Branch::all()->pluck('name', 'id');

        $branchRevenueTrends = $stats->groupBy(['branch_id', $groupBy])->map(function ($branchGroup, $branchId) use ($granularity, $branches) {
            Log::info('Processing branch', [
                'branch_id' => $branchId,
                'branch_name' => $branches[$branchId] ?? 'Unknown Branch',
                'group_count' => $branchGroup->count()
            ]);

            return [
                'branch_name' => $branches[$branchId] ?? 'Unknown Branch',
                'data' => collect($branchGroup)->map(function ($group, $period) use ($granularity) {
                    return [
                        $granularity => $period,
                        'total_sales' => $group->sum('total_sales') ?? 0,
                        'total_orders' => $group->sum('transaction_count') ?? 0,
                    ];
                })->values(),
            ];
        })->values();

        Log::info('branchRevenueTrends', ['data' => $branchRevenueTrends->toArray()]);

        return $branchRevenueTrends;
    }

    protected function getPhilippineHolidays($year)
    {
        $holidays = [
            ['name' => 'New Year\'s Day', 'date' => "$year-01-01"],
            ['name' => 'Chinese New Year', 'date' => "$year-01-29"],
            ['name' => 'EDSA People Power Revolution Anniversary', 'date' => "$year-02-25"],
            ['name' => 'Araw ng Kagitingan', 'date' => "$year-04-09"],
            ['name' => 'Maundy Thursday', 'date' => "$year-04-17"],
            ['name' => 'Good Friday', 'date' => "$year-04-18"],
            ['name' => 'Labor Day', 'date' => "$year-05-01"],
            ['name' => 'Independence Day', 'date' => "$year-06-12"],
            ['name' => 'Eid al-Fitr', 'date' => "$year-03-31"],
            ['name' => 'Eid al-Adha', 'date' => "$year-06-06"],
            ['name' => 'Ninoy Aquino Day', 'date' => "$year-08-21"],
            ['name' => 'National Heroes Day', 'date' => "$year-08-25"],
            ['name' => 'All Saints\' Day', 'date' => "$year-11-01"],
            ['name' => 'Bonifacio Day', 'date' => "$year-11-30"],
            ['name' => 'Christmas Day', 'date' => "$year-12-25"],
            ['name' => 'Rizal Day', 'date' => "$year-12-30"],
            ['name' => 'All Souls\' Day', 'date' => "$year-11-02"],
            ['name' => 'Christmas Eve', 'date' => "$year-12-24"],
            ['name' => 'New Year\'s Eve', 'date' => "$year-12-31"],
        ];

        return collect($holidays)->map(function ($holiday) {
            return [
                'name' => $holiday['name'],
                'date' => Carbon::parse($holiday['date'])->format('Y-m-d'),
            ];
        });
    }
}