<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Mail\LowInventoryAlert;
use App\Models\Branch;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Models\LaundryTransaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Recent transactions today (last 5)
        $transactionQuery = LaundryTransaction::with(['branch', 'serviceType', 'customer'])
            ->whereDate('created_at', now()->toDateString())
            ->latest();
        if ($user->role === 'staff') {
            $transactionQuery->where('branch_id', $user->branch_id);
        }
        $recentTransactions = $transactionQuery->take(5)->get();

        // Number of unique customers today
        $customersTodayQuery = LaundryTransaction::whereDate('created_at', now()->toDateString())
            ->selectRaw('COUNT(DISTINCT customer_id) as count');
        if ($user->role === 'staff') {
            $customersTodayQuery->where('branch_id', $user->branch_id);
        }
        $customersToday = $customersTodayQuery->first()->count;

        // Number of completed transactions today (Finished, Delivered, Picked Up)
        $completedTransactionsQuery = LaundryTransaction::whereDate('created_at', now()->toDateString())
            ->whereIn('status', ['Finished', 'Delivered', 'Picked Up']);
        if ($user->role === 'staff') {
            $completedTransactionsQuery->where('branch_id', $user->branch_id);
        }
        $completedTransactionsToday = $completedTransactionsQuery->count();

        // Number of pending transactions today
        $pendingTransactionsQuery = LaundryTransaction::whereDate('created_at', now()->toDateString())
            ->where('status', 'Pending');
        if ($user->role === 'staff') {
            $pendingTransactionsQuery->where('branch_id', $user->branch_id);
        }
        $pendingOrdersToday = $pendingTransactionsQuery->count();

        // Total orders today (all statuses)
        $ordersQuery = LaundryTransaction::whereDate('created_at', now()->toDateString());
        if ($user->role === 'staff') {
            $ordersQuery->where('branch_id', $user->branch_id);
        }
        $ordersToday = $ordersQuery->count();

        // Total revenue today: include all transactions (including pending) because payment is collected upfront,
        // and include additional service prices attached to transactions.
        $transactionsQuery = LaundryTransaction::whereDate('created_at', now()->toDateString());
        if ($user->role === 'staff') {
            $transactionsQuery->where('branch_id', $user->branch_id);
        }
        $transactionsSum = (float) $transactionsQuery->sum('amount');

        // Sum additional services for today's transactions
        $additionalSumQuery = DB::table('additional_service_transaction')
            ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
            ->whereDate('laundry_transactions.created_at', now()->toDateString());
        if ($user->role === 'staff') {
            $additionalSumQuery->where('laundry_transactions.branch_id', $user->branch_id);
        }
        $additionalSum = (float) $additionalSumQuery->sum('additional_service_transaction.price');

        $totalRevenueToday = $transactionsSum + $additionalSum;

        // Total revenue yesterday — include pending transactions and additional services
        // to match today's revenue calculation (payments collected upfront).
        $yesterdayTransactionsQuery = LaundryTransaction::whereDate('created_at', now()->subDay()->toDateString());
        if ($user->role === 'staff') {
            $yesterdayTransactionsQuery->where('branch_id', $user->branch_id);
        }
        $yesterdayTransactionsSum = (float) $yesterdayTransactionsQuery->sum('amount');

        // Sum additional services for yesterday's transactions
        $yesterdayAdditionalQuery = DB::table('additional_service_transaction')
            ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
            ->whereDate('laundry_transactions.created_at', now()->subDay()->toDateString());
        if ($user->role === 'staff') {
            $yesterdayAdditionalQuery->where('laundry_transactions.branch_id', $user->branch_id);
        }
        $yesterdayAdditionalSum = (float) $yesterdayAdditionalQuery->sum('additional_service_transaction.price');

        $yesterdayRevenue = $yesterdayTransactionsSum + $yesterdayAdditionalSum;

        // Low inventory (trigger threshold: quantity < 20)
        // We'll only notify items that have not yet been notified (low_notified_at is null)
        $inventoryQuery = InventoryItem::where('quantity', '<', 20)->whereNull('low_notified_at');
        if ($user->role === 'staff') {
            $inventoryQuery->where('branch_id', $user->branch_id);
        }

        $lowInventory = $inventoryQuery->get();

        // Group low items by branch to notify branch-specific admins/assistants
        try {
            if ($lowInventory->isNotEmpty()) {
                $grouped = $lowInventory->groupBy('branch_id');
                foreach ($grouped as $branchId => $branchItems) {
                    $cacheKey = 'low_inventory_alert_sent_' . $branchId . '_' . now()->format('Y_m_d');
                    Log::info('Dashboard low-inventory group check', ['branch_id' => $branchId, 'cache_key' => $cacheKey, 'items_count' => count($branchItems)]);
                    if (Cache::has($cacheKey)) {
                        Log::info('Skipping branch due to cache key present', ['branch_id' => $branchId, 'cache_key' => $cacheKey]);
                        continue;
                    }

                    // recipients for this branch (admins and admin_assistants)
                    $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])
                        ->where(function($q) use ($branchId) {
                            $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                        })->get();

                    if ($recipientUsers->isEmpty()) {
                        try { Log::warning('DashboardController: no branch-specific recipients found, falling back to all admins', ['branch_id'=>$branchId]); } catch (\Exception $__e) {}
                        $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])->get();
                    }

                    Log::info('Dashboard low-inventory recipients', ['branch_id' => $branchId, 'recipient_count' => $recipientUsers->count(), 'recipient_ids' => $recipientUsers->pluck('id')->values()->all()]);

                    $emails = $recipientUsers->pluck('email')->filter()->unique();
                    if ($emails->isNotEmpty()) {
                        Mail::to($emails->toArray())->send(new LowInventoryAlert($branchItems));
                    }

                    // Create DB notifications for each recipient
                    foreach ($recipientUsers as $recipientUser) {
                        $payload = [
                            'id' => (string) \Illuminate\Support\Str::uuid(),
                            'type' => 'LowInventoryNotification',
                            'notifiable_type' => 'App\\Models\\User',
                            'notifiable_id' => $recipientUser->id,
                            'data' => json_encode([
                                'message' => 'Low inventory items detected',
                                'audience' => 'admin_assistant',
                                'items' => $branchItems->map(function ($i) {
                                    return [
                                        'id' => $i->id ?? ($i['id'] ?? null),
                                        'name' => $i->name ?? ($i['name'] ?? null),
                                        'quantity' => $i->quantity ?? ($i['quantity'] ?? null),
                                    ];
                                })->values(),
                            ]),
                            'read_at' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        \Illuminate\Support\Facades\Log::info('Dashboard inserting low inventory notification', ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                        try {
                            \Illuminate\Support\Facades\DB::table('notifications')->insert($payload);
                            \Illuminate\Support\Facades\Log::info('Dashboard inserted low inventory notification', ['recipient_id' => $recipientUser->id, 'notification_id' => $payload['id']]);
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::error('Failed to insert low inventory notification: ' . $e->getMessage(), ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                        }
                    }

                    // mark sent for this branch today
                    Cache::put($cacheKey, true, now()->addDay());

                    // mark items as notified so future runs don't notify same items again
                    InventoryItem::whereIn('id', $branchItems->pluck('id')->toArray())->update(['low_notified_at' => now()]);
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Low inventory alert send failed: ' . $e->getMessage());
        }

        // Prepare lowItems for the dashboard view (all items below threshold, regardless of notification state)
        $lowItemsQuery = InventoryItem::where('quantity', '<', 20);
        if ($user->role === 'staff') {
            $lowItemsQuery->where('branch_id', $user->branch_id);
        }
        $lowItems = $lowItemsQuery->get();

        // Status breakdown for today
        $statuses = ['Pending', 'Finished', 'Delivered', 'Picked Up', 'Canceled'];
        $statusCounts = [];
        foreach ($statuses as $status) {
            $q = LaundryTransaction::whereDate('created_at', now()->toDateString())
                ->where('status', $status);
            if ($user->role === 'staff') {
                $q->where('branch_id', $user->branch_id);
            }
            $statusCounts[$status] = $q->count();
        }

        // Last 7 days revenue (including additional services), grouped by day
        $days = collect(range(0, 6))->map(function ($i) { return now()->subDays(6 - $i)->startOfDay(); });
        $weeklyRevenue = $days->map(function ($day) use ($user) {
            $dateStr = $day->toDateString();
            $tq = LaundryTransaction::whereDate('created_at', $dateStr);
            if ($user->role === 'staff') {
                $tq->where('branch_id', $user->branch_id);
            }
            $base = (float) $tq->sum('amount');

            $aq = DB::table('additional_service_transaction')
                ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
                ->whereDate('laundry_transactions.created_at', $dateStr);
            if ($user->role === 'staff') {
                $aq->where('laundry_transactions.branch_id', $user->branch_id);
            }
            $add = (float) $aq->sum('additional_service_transaction.price');

            return [
                'date' => $dateStr,
                'label' => $day->format('M d'),
                'total' => $base + $add,
            ];
        });

        // Count users by role (visible only to admin/assistant admin)
        $staffCount = $user->role === 'admin' || $user->role === 'admin_assistant' ? User::where('role', 'staff')->count() : 0;
        $assistantAdminCount = $user->role === 'admin' || $user->role === 'admin_assistant' ? User::where('role', 'admin_assistant')->count() : 0;
        $adminCount = $user->role === 'admin' || $user->role === 'admin_assistant' ? User::where('role', 'admin')->count() : 0;

        // Branch count: admin/admin_assistant see total branches, staff sees only their branch (if assigned)
        if ($user->role === 'staff') {
            $branchCount = $user->branch_id ? Branch::where('id', $user->branch_id)->count() : 0;
        } else {
            $branchCount = Branch::count();
        }

        return view('dashboard.index', compact(
            'user',
            'recentTransactions',
            'customersToday',
            'completedTransactionsToday',
            'pendingOrdersToday',
            'totalRevenueToday',
            'yesterdayRevenue',
            'lowInventory',
            'lowItems',
            'statusCounts',
            'weeklyRevenue',
            'staffCount',
            'assistantAdminCount',
            'adminCount'
            , 'branchCount'
        ));
    }
}