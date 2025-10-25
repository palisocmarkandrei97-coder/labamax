<?php

namespace App\Http\Controllers;

use App\Models\DailySubmission;
use App\Models\LaundryTransaction;
use App\Models\InventoryItem;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailySubmissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        Log::info('Fetching daily submissions for user', [
            'user_id' => $user->id,
            'role' => $user->role,
        ]);

        if (!$user->can('isAdmin')) {
            abort(403, 'Unauthorized action: Only admins can view daily submissions.');
        }

        $submissions = DailySubmission::with(['staff', 'branch'])
            ->orderBy('submitted_at', 'desc')
            ->paginate(10);

        // Compute total revenue per submission (transactions + additional services) efficiently
        try {
            $items = $submissions->items();
            $branchIds = collect($items)->pluck('branch_id')->unique()->filter()->values()->all();
            $dates = collect($items)->map(function($s){ return \Carbon\Carbon::parse($s->submitted_at)->toDateString(); })->unique()->values()->all();

            $revenueMap = [];

            if (!empty($branchIds) && !empty($dates)) {
                // Sum main transaction amounts grouped by branch and date
                $transSums = DB::table('laundry_transactions')
                    ->select('branch_id', DB::raw("DATE(created_at) as date"), DB::raw('SUM(amount) as sum'))
                    ->whereIn('branch_id', $branchIds)
                    ->whereIn(DB::raw('DATE(created_at)'), $dates)
                    ->groupBy('branch_id', DB::raw('DATE(created_at)'))
                    ->get();

                foreach ($transSums as $t) {
                    $key = $t->branch_id . '|' . $t->date;
                    $revenueMap[$key] = floatval($t->sum);
                }

                // Sum additional services grouped by laundry transaction branch/date and add to map
                $addSums = DB::table('additional_service_transaction')
                    ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
                    ->select('laundry_transactions.branch_id', DB::raw("DATE(laundry_transactions.created_at) as date"), DB::raw('SUM(additional_service_transaction.price) as sum'))
                    ->whereIn('laundry_transactions.branch_id', $branchIds)
                    ->whereIn(DB::raw('DATE(laundry_transactions.created_at)'), $dates)
                    ->groupBy('laundry_transactions.branch_id', DB::raw('DATE(laundry_transactions.created_at)'))
                    ->get();

                foreach ($addSums as $a) {
                    $key = $a->branch_id . '|' . $a->date;
                    $revenueMap[$key] = ($revenueMap[$key] ?? 0) + floatval($a->sum);
                }

                // Also compute transaction counts grouped by branch and date
                $transCounts = DB::table('laundry_transactions')
                    ->select('branch_id', DB::raw("DATE(created_at) as date"), DB::raw('COUNT(*) as cnt'))
                    ->whereIn('branch_id', $branchIds)
                    ->whereIn(DB::raw('DATE(created_at)'), $dates)
                    ->groupBy('branch_id', DB::raw('DATE(created_at)'))
                    ->get();

                $countMap = [];
                foreach ($transCounts as $tc) {
                    $k = $tc->branch_id . '|' . $tc->date;
                    $countMap[$k] = intval($tc->cnt);
                }
            }

            // Attach computed revenue to each submission model for easy display in view
            foreach ($items as $s) {
                $d = \Carbon\Carbon::parse($s->submitted_at)->toDateString();
                $key = ($s->branch_id ?? '') . '|' . $d;
                $s->total_revenue = $revenueMap[$key] ?? 0;
                // attach transaction count if available
                $s->transactions = $countMap[$key] ?? 0;
            }

            // Reassign items back into the paginator (keeps pagination metadata)
            $submissions->setCollection(collect($items));
        } catch (\Exception $e) {
            Log::error('Failed to compute per-submission revenue', ['error' => $e->getMessage()]);
            // proceed without per-submission totals
        }

        Log::info('Daily submissions fetched', [
            'count' => $submissions->count(),
            'first_submission' => $submissions->first() ? [
                'id' => $submissions->first()->id,
                'submitted_at' => $submissions->first()->submitted_at,
                'submitted_at_type' => gettype($submissions->first()->submitted_at),
                'data' => $submissions->first()->data,
            ] : 'No submissions',
        ]);

        return view('daily-submissions.index', compact('submissions'));
    }

    public function create()
    {
        $user = Auth::user();
        Log::info('Accessing daily-submissions.create', [
            'user_id' => $user ? $user->id : 'No user',
            'role' => $user ? $user->role : 'No role',
            'branch_id' => $user ? $user->branch_id : 'No branch',
        ]);

        if (!$user || $user->branch_id === null) {
            Log::error('Staff has no assigned branch or not authenticated', [
                'user_id' => $user ? $user->id : 'No user',
            ]);
            return redirect()->back()->with('error', 'No branch assigned to your account or not authenticated.');
        }

        // Calculate total revenue for the branch for today
        try {
            $branchId = $user->branch_id;
            $today = Carbon::today();

            // Sum of main transaction amounts for today
            $transactionSum = LaundryTransaction::where('branch_id', $branchId)
                ->whereDate('created_at', $today)
                ->sum('amount');

            // Sum of additional services linked to today's transactions for this branch
            $additionalSum = DB::table('additional_service_transaction')
                ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
                ->where('laundry_transactions.branch_id', $branchId)
                ->whereDate('laundry_transactions.created_at', $today)
                ->sum('additional_service_transaction.price');

            $totalRevenue = floatval($transactionSum) + floatval($additionalSum);
        } catch (\Exception $e) {
            Log::error('Failed to calculate branch revenue', ['error' => $e->getMessage()]);
            $totalRevenue = 0;
        }

        // Resolve branch name for display
        try {
            $branchName = Branch::find($branchId)?->name ?? 'Unknown';
        } catch (\Exception $e) {
            Log::error('Failed to load branch name', ['error' => $e->getMessage(), 'branch_id' => $branchId]);
            $branchName = 'Unknown';
        }

        // Check if a submission already exists for this branch today
        try {
            $todaySubmission = DailySubmission::where('branch_id', $branchId)
                ->whereDate('submitted_at', Carbon::today())
                ->first();
            $alreadySubmitted = $todaySubmission !== null;
        } catch (\Exception $e) {
            Log::error('Failed to check existing daily submission', ['error' => $e->getMessage(), 'branch_id' => $branchId]);
            $todaySubmission = null;
            $alreadySubmitted = false;
        }

        // Compute inventory sales (items used today) for this branch
        try {
            $inventoryRows = DB::table('inventory_items')
                ->join('inventory_transaction', 'inventory_items.id', '=', 'inventory_transaction.inventory_id')
                ->join('laundry_transactions', 'inventory_transaction.transaction_id', '=', 'laundry_transactions.id')
                ->where('laundry_transactions.branch_id', $branchId)
                ->whereDate('laundry_transactions.created_at', $today)
                ->select('inventory_items.id', 'inventory_items.name', 'inventory_items.price', DB::raw('SUM(inventory_transaction.quantity) as quantity_used'))
                ->groupBy('inventory_items.id', 'inventory_items.name', 'inventory_items.price')
                ->havingRaw('SUM(inventory_transaction.quantity) > 0')
                ->get();

            $inventorySales = $inventoryRows->map(function ($r) {
                $r->subtotal = floatval($r->price) * floatval($r->quantity_used);
                return $r;
            });

            // Get inventory items for this branch that were NOT used today
            $usedIds = $inventoryRows->pluck('id')->filter()->all();
            $unusedInventory = InventoryItem::where('branch_id', $branchId)
                ->when(count($usedIds) > 0, fn($q) => $q->whereNotIn('id', $usedIds))
                ->get();

            // Merge unused inventory into inventorySales so they show up with quantity_used = 0
            $inventorySalesById = $inventorySales->keyBy('id');
            foreach ($unusedInventory as $ui) {
                if (!$inventorySalesById->has($ui->id)) {
                    $inventorySalesById->put($ui->id, (object) [
                        'id' => $ui->id,
                        'name' => $ui->name,
                        'price' => $ui->price,
                        'quantity_used' => 0,
                        'subtotal' => 0,
                    ]);
                }
            }

            $inventorySales = $inventorySalesById->values();

            $totalInventorySales = $inventorySales->sum('subtotal');
        } catch (\Exception $e) {
            Log::error('Failed to compute inventory sales', ['error' => $e->getMessage()]);
            $inventorySales = collect();
            $totalInventorySales = 0;
        }

        return view('daily-submissions.create', compact('totalRevenue', 'branchName', 'inventorySales', 'totalInventorySales', 'alreadySubmitted', 'todaySubmission'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        Log::info('Attempting to create daily submission', [
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'input' => $request->all(),
        ]);

        $validated = $request->validate([
            'receipt_start' => ['required', 'string', 'max:50'],
            'receipt_end' => ['required', 'string', 'max:50'],
            'cash_drawer_start' => ['required', 'numeric', 'min:0'],
            'cash_drawer_end' => ['required', 'numeric', 'min:0'],
            'staff_on_duty' => ['required', 'string', 'max:255'],
            'expenses' => ['nullable', 'array'],
            'expenses.*.details' => ['required_with:expenses', 'string', 'max:255'],
            'expenses.*.amount' => ['required_with:expenses', 'numeric', 'min:0'],
            'machine_readings' => ['required', 'array', 'min:5'],
            'machine_readings.*.washer' => ['required', 'numeric', 'min:0'],
            'machine_readings.*.dryer' => ['required', 'numeric', 'min:0'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
            'performed_by_first_name' => ['required', 'string', 'max:255'],
            'performed_by_last_name' => ['required', 'string', 'max:255'],
        ]);

        if ($user->branch_id === null) {
            Log::error('Staff has no assigned branch', ['user_id' => $user->id]);
            return redirect()->back()->with('error', 'No branch assigned to your account.');
        }

        // Prevent duplicate submission for the same branch and date
        try {
            $existing = DailySubmission::where('branch_id', $user->branch_id)
                ->whereDate('submitted_at', Carbon::today())
                ->exists();
            if ($existing) {
                Log::warning('Attempt to create duplicate daily submission', ['user_id' => $user->id, 'branch_id' => $user->branch_id]);
                return redirect()->route('daily-submissions.create')
                    ->with('error', 'A daily submission for today already exists for your branch.');
            }
        } catch (\Exception $e) {
            Log::error('Failed to check duplicate submission before create', ['error' => $e->getMessage()]);
            // allow flow to continue (fail-safe) — creation might still be attempted and database unique constraint should be enforced if present
        }

        // derive performed_by from authenticated user's name (server-enforced)
        $nameParts = preg_split('/\s+/', trim($user->name));
        $performedFirst = $nameParts[0] ?? ($validated['performed_by_first_name'] ?? '');
        $performedLast = count($nameParts) > 1 ? $nameParts[count($nameParts) - 1] : ($validated['performed_by_last_name'] ?? '');

        $data = [
            'general_information' => [
                'receipt_start' => $validated['receipt_start'],
                'receipt_end' => $validated['receipt_end'],
                'cash_drawer_start' => $validated['cash_drawer_start'],
                'cash_drawer_end' => $validated['cash_drawer_end'],
                'staff_on_duty' => $validated['staff_on_duty'],
            ],
            'expenses' => $validated['expenses'] ?? [],
            'machine_readings' => $validated['machine_readings'],
            // performed_by is enforced server-side from authenticated user and cannot be overridden by request
            'performed_by' => [
                'first_name' => $performedFirst,
                'last_name' => $performedLast,
            ],
        ];

        $submission = DailySubmission::create([
            'staff_id' => $user->id,
            'branch_id' => $user->branch_id,
            'content' => $validated['comment'],
            'data' => $data,
            'submitted_at' => Carbon::now(),
        ]);

        Log::info('Daily submission created', [
            'user_id' => $user->id,
            'submission_id' => $submission->id,
            'submitted_at' => $submission->submitted_at,
            'data' => $data,
        ]);

        return redirect()->route('daily-submissions.create')
            ->with('success', 'Daily submission created successfully.');
    }

    public function show(DailySubmission $dailySubmission)
    {
        $user = Auth::user();

        if (!$user->can('isAdmin')) {
            abort(403, 'Unauthorized action: Only admins can view daily submissions.');
        }

        Log::info('Viewing daily submission', [
            'user_id' => $user->id,
            'submission_id' => $dailySubmission->id,
            'submitted_at' => $dailySubmission->submitted_at,
            'data' => $dailySubmission->data,
        ]);

        // Compute additional contextual summaries for the show view: revenue, transaction count, inventory sales
        $totalRevenue = 0;
        $transactionCount = 0;
        $inventorySales = collect();
        $totalInventorySales = 0;

        try {
            $branchId = $dailySubmission->branch_id;
            $submissionDate = Carbon::parse($dailySubmission->submitted_at)->toDateString();

            // Transactions and additional services total for the submission date
            $transactionSum = LaundryTransaction::where('branch_id', $branchId)
                ->whereDate('created_at', $submissionDate)
                ->sum('amount');

            $additionalSum = DB::table('additional_service_transaction')
                ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
                ->where('laundry_transactions.branch_id', $branchId)
                ->whereDate('laundry_transactions.created_at', $submissionDate)
                ->sum('additional_service_transaction.price');

            $totalRevenue = floatval($transactionSum) + floatval($additionalSum);
            $transactionCount = LaundryTransaction::where('branch_id', $branchId)
                ->whereDate('created_at', $submissionDate)
                ->count();

            // Inventory sales used on that date for the branch
            $inventoryRows = DB::table('inventory_items')
                ->join('inventory_transaction', 'inventory_items.id', '=', 'inventory_transaction.inventory_id')
                ->join('laundry_transactions', 'inventory_transaction.transaction_id', '=', 'laundry_transactions.id')
                ->where('laundry_transactions.branch_id', $branchId)
                ->whereDate('laundry_transactions.created_at', $submissionDate)
                ->select('inventory_items.id', 'inventory_items.name', 'inventory_items.price', DB::raw('SUM(inventory_transaction.quantity) as quantity_used'))
                ->groupBy('inventory_items.id', 'inventory_items.name', 'inventory_items.price')
                ->havingRaw('SUM(inventory_transaction.quantity) > 0')
                ->get();

            $inventorySales = $inventoryRows->map(function ($r) {
                $r->subtotal = floatval($r->price) * floatval($r->quantity_used);
                return $r;
            });

            // Merge unused inventory for the branch so admin can see available items
            $usedIds = $inventoryRows->pluck('id')->filter()->all();
            $unusedInventory = InventoryItem::where('branch_id', $branchId)
                ->when(count($usedIds) > 0, fn($q) => $q->whereNotIn('id', $usedIds))
                ->get();

            $inventoryById = $inventorySales->keyBy('id');
            foreach ($unusedInventory as $ui) {
                if (!$inventoryById->has($ui->id)) {
                    $inventoryById->put($ui->id, (object) [
                        'id' => $ui->id,
                        'name' => $ui->name,
                        'price' => $ui->price,
                        'quantity_used' => 0,
                        'subtotal' => 0,
                    ]);
                }
            }

            $inventorySales = $inventoryById->values();
            $totalInventorySales = $inventorySales->sum('subtotal');
        } catch (\Exception $e) {
            Log::error('Failed to compute show-view summaries', ['error' => $e->getMessage(), 'submission_id' => $dailySubmission->id]);
        }

        return view('daily-submissions.show', compact('dailySubmission', 'totalRevenue', 'transactionCount', 'inventorySales', 'totalInventorySales'));
    }

    /**
     * Handle bulk add/processing of selected daily submissions.
     * Accepts an array of submission IDs as `selected` in the request.
     * Returns JSON { success: true, count: n } on success.
     */
    public function bulkAdd(Request $request)
    {
        $user = Auth::user();
        if (!$user || !($user->can('isAdmin') || $user->can('isAdminAssistant'))) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $ids = $request->input('selected', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No submissions selected'], 422);
        }

        try {
            \Log::info('Bulk add requested for daily submissions', ['user_id' => $user->id, 'selected_ids' => $ids]);

            // Load submissions to determine branch/date pairs
            $subs = DailySubmission::whereIn('id', $ids)->get(['id', 'branch_id', 'submitted_at']);
            $pairs = $subs->map(function($s){
                return [
                    'branch_id' => $s->branch_id,
                    'date' => Carbon::parse($s->submitted_at)->toDateString(),
                ];
            })->unique(function($v){ return $v['branch_id'] . '|' . $v['date']; })->values();

            $breakdown = [];
            $totalRevenue = 0.0;
            $totalTransactions = 0;

            if ($pairs->isNotEmpty()) {
                // Build base query for transactions that match any (branch_id, date)
                $transQuery = DB::table('laundry_transactions')
                    ->where(function($q) use ($pairs) {
                        foreach ($pairs as $p) {
                            $q->orWhere(function($q2) use ($p) {
                                $q2->where('branch_id', $p['branch_id'])->whereDate('created_at', $p['date']);
                            });
                        }
                    });

                // Get sums and counts grouped by branch/date
                $transSums = $transQuery->select('branch_id', DB::raw("DATE(created_at) as date"), DB::raw('SUM(amount) as sum'), DB::raw('COUNT(*) as cnt'))
                    ->groupBy('branch_id', DB::raw('DATE(created_at)'))
                    ->get();

                $transMap = [];
                foreach ($transSums as $t) {
                    $key = $t->branch_id . '|' . $t->date;
                    $transMap[$key] = ['sum' => floatval($t->sum), 'cnt' => intval($t->cnt)];
                }

                // Additional services grouped the same way
                $addSums = DB::table('additional_service_transaction')
                    ->join('laundry_transactions', 'additional_service_transaction.laundry_transaction_id', '=', 'laundry_transactions.id')
                    ->where(function($q) use ($pairs) {
                        foreach ($pairs as $p) {
                            $q->orWhere(function($q2) use ($p) {
                                $q2->where('laundry_transactions.branch_id', $p['branch_id'])->whereDate('laundry_transactions.created_at', $p['date']);
                            });
                        }
                    })
                    ->select('laundry_transactions.branch_id', DB::raw("DATE(laundry_transactions.created_at) as date"), DB::raw('SUM(additional_service_transaction.price) as sum'))
                    ->groupBy('laundry_transactions.branch_id', DB::raw('DATE(laundry_transactions.created_at)'))
                    ->get();

                $addMap = [];
                foreach ($addSums as $a) {
                    $key = $a->branch_id . '|' . $a->date;
                    $addMap[$key] = floatval($a->sum);
                }

                // Combine into breakdown
                foreach ($pairs as $p) {
                    $key = $p['branch_id'] . '|' . $p['date'];
                    $trans = $transMap[$key] ?? ['sum' => 0.0, 'cnt' => 0];
                    $add = $addMap[$key] ?? 0.0;
                    $revenue = floatval($trans['sum']) + floatval($add);
                    $count = intval($trans['cnt']);

                    $branchName = null;
                    try { $branchName = DB::table('branches')->where('id', $p['branch_id'])->value('name'); } catch (\Exception $e) { $branchName = null; }

                    $breakdown[] = [
                        'branch_id' => $p['branch_id'],
                        'branch_name' => $branchName,
                        'date' => $p['date'],
                        'revenue' => $revenue,
                        'transactions' => $count,
                    ];

                    $totalRevenue += $revenue;
                    $totalTransactions += $count;
                }
            }

            // Optionally mark processed_at (best-effort)
            try {
                DailySubmission::whereIn('id', $ids)->update(['processed_at' => now()]);
            } catch (\Exception $e) {
                \Log::warning('Could not update processed_at for daily submissions in bulkAdd: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'count' => count($ids),
                'total_revenue' => $totalRevenue,
                'total_transactions' => $totalTransactions,
                'breakdown' => $breakdown,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed bulkAdd daily submissions', ['error' => $e->getMessage(), 'user_id' => $user->id]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }
}