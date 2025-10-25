<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\InventoryHistory;
use App\Models\LaundryTransaction;
use App\Models\ServiceType;
use App\Models\Branch;
use App\Models\Complaint;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use App\Mail\LowInventoryAlert;
use App\Models\User;

class LaundryTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\StaffOnly::class)->except(['index', 'show', 'history', 'export','respond','submitResponse','complaints']);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        Log::info('Fetching transactions for user', [
            'user_id' => $user->id,
            'role' => $user->role,
            'branch_id' => $user->branch_id,
            'filters' => $request->all(),
        ]);

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date|before_or_equal:now',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'nullable|in:Pending,Picked Up,Delivered,Canceled,Finished',
        ]);

        $query = LaundryTransaction::with('branch', 'serviceType', 'customer', 'user', 'additionalInventoryItems', 'additionalServices.serviceType')
            ->orderBy('created_at', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if ($user->role === 'staff' && !is_null($user->branch_id)) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($request->filled('branch_id')) {
            $query->where('branch_id', $request->input('branch_id'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'Finished') {
                $query->where('washing_status', 'Finished')
                      ->whereNotIn('status', ['Delivered', 'Picked Up']);
            } else {
                $query->where('status', $status);
            }
        }

        $transactions = $query->paginate(10);

        $pendingCountQuery = LaundryTransaction::where('status', 'Pending');
        $inProgressCountQuery = LaundryTransaction::where('washing_status', 'In Progress');
        $finishedCountQuery = LaundryTransaction::where('washing_status', 'Finished')
            ->whereNotIn('status', ['Delivered', 'Picked Up']);

        if ($user->role === 'staff' && !is_null($user->branch_id)) {
            $pendingCountQuery->where('branch_id', $user->branch_id);
            $inProgressCountQuery->where('branch_id', $user->branch_id);
            $finishedCountQuery->where('branch_id', $user->branch_id);
        } elseif ($request->filled('branch_id')) {
            $pendingCountQuery->where('branch_id', $request->input('branch_id'));
            $inProgressCountQuery->where('branch_id', $request->input('branch_id'));
            $finishedCountQuery->where('branch_id', $request->input('branch_id'));
        }

        $pendingCount = $pendingCountQuery->count();
        $inProgressCount = $inProgressCountQuery->count();
        $finishedCount = $finishedCountQuery->count();

        Log::info('Pagination details', [
            'total_transactions' => $transactions->total(),
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'per_page' => $transactions->perPage(),
            'has_more_pages' => $transactions->hasMorePages(),
            'query' => $query->toSql(),
            'bindings' => $query->getBindings(),
            'next_page_url' => $transactions->nextPageUrl(),
            'previous_page_url' => $transactions->previousPageUrl(),
            'pending_count' => $pendingCount,
            'in_progress_count' => $inProgressCount,
            'finished_count' => $finishedCount,
        ]);

        $branches = $user->role === 'admin'
            ? Branch::orderBy('name')->get(['id', 'name'])
            : Branch::where('id', $user->branch_id)->get(['id', 'name']);

        return view('transactions.index', compact('transactions', 'branches', 'pendingCount', 'inProgressCount', 'finishedCount'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'staff') {
            return redirect()->route('transactions.index')->with('error', 'Unauthorized action.');
        }

        // Clear form_submitted session key to prevent lingering errors
        session()->forget('form_submitted');

        $services = ServiceType::where(function ($query) use ($user) {
            $query->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
        })->get();
        $inventoryItems = InventoryItem::where('branch_id', $user->branch_id)->get();

        return view('transactions.create', compact('services', 'inventoryItems'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $branchId = $user->branch_id;

        if (is_null($branchId)) {
            Log::error('Staff has no assigned branch', ['user_id' => $user->id]);
            return back()->withInput()->with('error', 'No branch assigned to your account.')->with('form_submitted', true);
        }

        $rules = [
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{10,15}$/'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_gmail' => ['nullable', 'email', 'max:255'],
            'preferences.detergent_type' => ['nullable', 'in:hypoallergenic,regular,fragrance-free'],
            'customer_description' => ['nullable', 'string', 'max:1000'],
            'transaction_type' => ['required', 'in:pickup,delivery'],
            'date_time' => ['required', 'date', 'after:now'],
            'service_type_id' => ['required', 'exists:service_types,id'],
            'batches' => ['required', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'min:0'],
            'apply_discount' => ['nullable', 'boolean'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'additional_items.*.inventory_id' => ['nullable', 'exists:inventory_items,id'],
            'additional_items.*.quantity' => ['nullable', 'numeric', 'min:0.01'],
            'additional_items.*.unit' => ['nullable', 'string', 'max:50'],
            'additional_services.*.service_type_id' => ['nullable', 'exists:service_types,id'],
            'additional_services.*.price' => ['nullable', 'numeric', 'min:0.01'],
            'additional_services.*.note' => ['nullable', 'string', 'max:1000'],
            'form_submitted' => ['required', 'in:1'],
        ];

        // Run base validation first
        $validated = $request->validate($rules, [
            'phone_number.regex' => 'The phone number must be a valid number with 10 to 15 digits, optionally starting with a "+".',
            'amount.min' => 'The total cost must be greater than ₱0.00.',
            'date_time.after' => 'The date and time must be in the future.',
            'additional_items.*.quantity.min' => 'The quantity for additional items must be at least 0.01.',
            'additional_services.*.price.min' => 'The price for additional services must be at least ₱0.01.',
        ]);

        // Conditional validation: require customer_address only when transaction_type === 'delivery'
        if ($request->input('transaction_type') === 'delivery') {
            $request->validate([
                'customer_address' => ['required', 'string', 'max:1000'],
            ], [
                'customer_address.required' => 'Customer address is required for delivery transactions.',
            ]);
        }

        // Server-side availability validation for additional items to provide user-friendly errors before attempting db changes
        $availabilityErrors = [];
        if ($request->filled('additional_items')) {
            foreach ($request->input('additional_items') as $idx => $item) {
                if (!empty($item['inventory_id']) && !empty($item['quantity'])) {
                    $inventoryItem = InventoryItem::find($item['inventory_id']);
                    if (!$inventoryItem) {
                        $availabilityErrors[] = "Selected inventory item (row " . ($idx + 1) . ") does not exist.";
                    } else {
                        $available = $inventoryItem->quantity;
                        $requested = floatval($item['quantity']);
                        if ($requested > $available) {
                            $availabilityErrors[] = "Requested quantity for {$inventoryItem->name} (row " . ($idx + 1) . ") is greater than available ({$requested} > {$available}).";
                        }
                    }
                }
            }
        }

        if (!empty($availabilityErrors)) {
            return back()->withInput()->with('error', implode(' ', $availabilityErrors))->with('form_submitted', true);
        }

        DB::beginTransaction();
        try {
            // Debug: Verify AdditionalServiceTransaction class exists
            if (!class_exists(\App\Models\AdditionalServiceTransaction::class)) {
                throw new \Exception('AdditionalServiceTransaction model class not found. Check file and namespace.');
            }

            // Find or create customer
            $customer = Customer::where('phone', $validated['phone_number'])->first();
            if (!$customer) {
                $customer = Customer::create([
                    'phone' => $validated['phone_number'],
                    'name' => $validated['customer_name'] ?? 'Unknown Customer',
                    'gmail' => $validated['customer_gmail'] ?? null,
                    'address' => $validated['customer_address'] ?? null,
                    'description' => $validated['customer_description'] ?? null,
                    'preferences' => ['detergent_type' => data_get($validated, 'preferences.detergent_type')],
                ]);
                Log::info('Created new customer', [
                    'customer_id' => $customer->id,
                    'phone' => $validated['phone_number'],
                ]);
            } else {
                // Update customer details if provided
                $customer->update([
                    'name' => $validated['customer_name'] ?? $customer->name,
                    'gmail' => $validated['customer_gmail'] ?? $customer->gmail,
                    'address' => $validated['customer_address'] ?? $customer->address,
                    'description' => $validated['customer_description'] ?? $customer->description,
                    'preferences' => ['detergent_type' => data_get($validated, 'preferences.detergent_type') ?? data_get($customer->preferences, 'detergent_type')],
                ]);
            }

            // Discount logic
            $branch = Branch::findOrFail($branchId);
            $amount = $validated['amount'];
            $discountApplied = false;
            $promoApplied = false;
            // If promo is selected, set amount to 0
            if (isset($validated['apply_promo']) && $validated['apply_promo']) {
                $amount = 0;
                $promoApplied = true;
            } elseif ($branch->discount_enabled && $branch->discount_percent > 0 && isset($validated['apply_discount']) && $validated['apply_discount']) {
                $amount = $amount - ($amount * ($branch->discount_percent / 100));
                $discountApplied = true;
            }

            // Create the transaction
            $transaction = LaundryTransaction::create([
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'service_type_id' => $validated['service_type_id'],
                'batches' => $validated['batches'],
                'amount' => $amount,
                'user_id' => $user->id,
                'branch_id' => $branchId,
                'status' => 'Pending',
                'washing_status' => 'Not Started',
                'transaction_type' => $validated['transaction_type'],
                'pickup_date' => $validated['transaction_type'] === 'pickup' ? $validated['date_time'] : null,
                'delivery_date' => $validated['transaction_type'] === 'delivery' ? $validated['date_time'] : null,
                'description' => $validated['customer_description'],
            ]);

            // Deduct inventory for the main service
            $service = ServiceType::with('inventoryItems')->findOrFail($validated['service_type_id']);
            foreach ($service->inventoryItems as $inventoryItem) {
                $pivotQuantity = $inventoryItem->pivot->quantity * $validated['batches'];
                $pivotUnit = $inventoryItem->pivot->unit;

                if ($inventoryItem->quantity < $pivotQuantity) {
                    throw new \Exception("Insufficient quantity for item: {$inventoryItem->name} in main service.");
                }

                $inventoryItem->quantity -= $pivotQuantity;
                $inventoryItem->save();

                // Handle low inventory transition notification for this item
                try {
                    $this->handleInventoryQuantityChange($inventoryItem, $inventoryItem->quantity + $pivotQuantity, $inventoryItem->quantity);
                } catch (\Exception $e) {
                    Log::error('Failed to handle low inventory transition after deduct in transaction store (main service): ' . $e->getMessage());
                }

                InventoryHistory::create([
                    'inventory_item_id' => $inventoryItem->id,
                    'user_id' => $user->id,
                    'action' => 'deduct',
                    'quantity_change' => -$pivotQuantity,
                    'new_quantity' => $inventoryItem->quantity,
                    'unit' => $pivotUnit,
                    'notes' => "Deducted for main service in transaction #{$transaction->id}",
                ]);

                $transaction->additionalInventoryItems()->attach($inventoryItem->id, [
                    'quantity' => $pivotQuantity,
                    'unit' => $pivotUnit,
                ]);
            }

            // Handle additional items
            if (isset($validated['additional_items'])) {
                foreach ($validated['additional_items'] as $item) {
                    if (!empty($item['inventory_id']) && !empty($item['quantity'])) {
                        $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                        if ($inventoryItem->quantity < $item['quantity']) {
                            throw new \Exception("Insufficient quantity for item: {$inventoryItem->name} in additional items.");
                        }

                        $inventoryItem->quantity -= $item['quantity'];
                        $inventoryItem->save();

                        // Handle low inventory transition notification for this item (additional items)
                        try {
                            $this->handleInventoryQuantityChange($inventoryItem, $inventoryItem->quantity + $item['quantity'], $inventoryItem->quantity);
                        } catch (\Exception $e) {
                            Log::error('Failed to handle low inventory transition after deduct in transaction store (additional item): ' . $e->getMessage());
                        }

                        InventoryHistory::create([
                            'inventory_item_id' => $inventoryItem->id,
                            'user_id' => $user->id,
                            'action' => 'deduct',
                            'quantity_change' => -$item['quantity'],
                            'new_quantity' => $inventoryItem->quantity,
                            'unit' => $item['unit'] ?? $inventoryItem->unit,
                            'notes' => "Deducted for additional item in transaction #{$transaction->id}",
                        ]);

                        $transaction->additionalInventoryItems()->attach($inventoryItem->id, [
                            'quantity' => $item['quantity'],
                            'unit' => $item['unit'] ?? $inventoryItem->unit,
                        ]);
                    }
                }
            }

            // Handle additional services
            if (isset($validated['additional_services'])) {
            // Remove old additional services
            \App\Models\AdditionalServiceTransaction::where('laundry_transaction_id', $transaction->id)->delete();
            foreach ($validated['additional_services'] as $additional) {
                if (!empty($additional['service_type_id']) && !empty($additional['price'])) {
                    \App\Models\AdditionalServiceTransaction::create([
                        'laundry_transaction_id' => $transaction->id,
                        'service_type_id' => $additional['service_type_id'],
                        'price' => $additional['price'],
                        'note' => $additional['note'] ?? null,
                    ]);

                    // Fetch the actual ServiceType model
                    $additionalServiceType = ServiceType::with('inventoryItems')->findOrFail($additional['service_type_id']);

                    // Deduct inventory for additional service
                    foreach ($additionalServiceType->inventoryItems as $inventoryItem) {
                        $pivotQuantity = $inventoryItem->pivot->quantity; // No batches for add-ons
                        $pivotUnit = $inventoryItem->pivot->unit;

                        if ($inventoryItem->quantity < $pivotQuantity) {
                            throw new \Exception("Insufficient quantity for item: {$inventoryItem->name} in additional service.");
                        }

                        $inventoryItem->quantity -= $pivotQuantity;
                        $inventoryItem->save();

                        // Handle low inventory transition notification for this item (additional service)
                        try {
                            $this->handleInventoryQuantityChange($inventoryItem, $inventoryItem->quantity + $pivotQuantity, $inventoryItem->quantity);
                        } catch (\Exception $e) {
                            Log::error('Failed to handle low inventory transition after deduct in transaction store (additional service): ' . $e->getMessage());
                        }

                        InventoryHistory::create([
                            'inventory_item_id' => $inventoryItem->id,
                            'user_id' => $user->id,
                            'action' => 'deduct',
                            'quantity_change' => -$pivotQuantity,
                            'new_quantity' => $inventoryItem->quantity,
                            'unit' => $pivotUnit,
                            'notes' => "Deducted for additional service in transaction #{$transaction->id}",
                        ]);
                    }
                }
            }
            }

            // Record transaction history
            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'customer_name' => $customer->name,
                'service_type_id' => $validated['service_type_id'],
                'batches' => $validated['batches'],
                'amount' => $validated['amount'],
                'description' => $validated['customer_description'],
                'status' => 'Pending',
                'washing_status' => 'Not Started',
                'transaction_type' => $validated['transaction_type'],
                'user_id' => $user->id,
                'action' => 'created',
                'details' => 'Transaction created by ' . $user->name,
            ]);

            DB::commit();
            Log::info('Transaction created successfully', [
                'transaction_id' => $transaction->id,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
            ]);

            return redirect()->route('transactions.index')->with('success', 'Transaction created successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transaction creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
                'input' => $request->except(['_token']),
            ]);
            return back()->withInput()->with('error', 'Failed to create transaction: ' . $e->getMessage())->with('form_submitted', true);
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        Log::info('Attempting to view transaction', [
            'transaction_id' => $id,
            'user_id' => $user->id,
            'role' => $user->role,
            'branch_id' => $user->branch_id,
        ]);

        try {
            $transaction = LaundryTransaction::with([
                'customer',
                'serviceType',
                'user',
                'branch',
                'complaints',
                'additionalInventoryItems',
                'additionalServices.serviceType'
            ])->where('id', $id);

            if ($user->role === 'staff' && !is_null($user->branch_id)) {
                $transaction->where('branch_id', $user->branch_id);
            }

            $transaction = $transaction->firstOrFail();

            // If caller provided a customer_id query param (from notifications), log mismatch if any
            try {
                $requestedCustomerId = request()->query('customer_id');
                if ($requestedCustomerId && $transaction->customer_id && intval($requestedCustomerId) !== intval($transaction->customer_id)) {
                    Log::warning('Notification link customer_id mismatch', [
                        'transaction_id' => $transaction->id,
                        'link_customer_id' => $requestedCustomerId,
                        'transaction_customer_id' => $transaction->customer_id,
                        'user_id' => $user->id,
                    ]);
                }
            } catch (\Exception $e) {
                // ignore logging failures
            }

            $inventoryItems = $transaction->serviceType ? $transaction->serviceType->inventoryItems : collect();
            $additionalItems = $transaction->additionalInventoryItems;

            // Check if this is an AJAX request for modal
            if (request()->ajax() || request()->wantsJson()) {
                // Determine permissions for the current user to perform actions on this transaction
                $currentUser = Auth::user();
                $canStart = false;
                $canEdit = false;
                $canCancel = false;
                $canFinish = false;

                try {
                    if ($currentUser) {
                        // staff can perform actions only for their branch
                        $isStaffForBranch = $currentUser->role === 'staff' && $currentUser->branch_id === $transaction->branch_id;


                        // Start: washing not started and user is staff for branch
                        $canStart = $isStaffForBranch && $transaction->washing_status === 'Not Started' && in_array($transaction->status, ['Pending', 'Picked Up', 'Delivered']);

                        // Finish: washing in progress and user is staff for branch
                        $canFinish = $isStaffForBranch && $transaction->washing_status === 'In Progress' && in_array($transaction->status, ['Pending', 'Picked Up', 'Delivered']);

                        // Edit: only when not completed/picked/delivered and user is staff for branch
                        $canEdit = $isStaffForBranch && is_null($transaction->actual_pickup_date) && is_null($transaction->actual_delivery_date) && in_array($transaction->status, ['Pending', 'Picked Up', 'Delivered']);

                        // Cancel: allowed if not yet picked up/delivered and washing hasn't started
                        $canCancel = $isStaffForBranch && is_null($transaction->actual_pickup_date) && is_null($transaction->actual_delivery_date) && $transaction->status !== 'Canceled' && $transaction->washing_status === 'Not Started';
                    }
                } catch (\Exception $e) {
                    // default to false on error
                }

                return response()->json([
                    'transaction' => [
                        'branch_id' => $transaction->branch_id,
                        'can_start' => $canStart,
                        'can_finish' => $canFinish,
                        'can_edit' => $canEdit,
                        'can_cancel' => $canCancel,
                        'id' => $transaction->id,
                        'customer_name' => $transaction->customer_name,
                        'customer_phone' => $transaction->customer ? $transaction->customer->phone : null,
                        'customer_email' => $transaction->customer ? $transaction->customer->gmail : null,
                        'customer_address' => $transaction->customer ? $transaction->customer->address : null,
                        'customer_description' => $transaction->description ?? ($transaction->customer ? $transaction->customer->description : null),
                        'service_type' => $transaction->serviceType ? $transaction->serviceType->name : null,
                        'batches' => $transaction->batches,
                        'amount' => $transaction->amount,
                        'status' => $transaction->status,
                        'washing_status' => $transaction->washing_status,
                        'branch_name' => $transaction->branch ? $transaction->branch->name : null,
                        'pickup_date' => $transaction->pickup_date ? $transaction->pickup_date->format('M d, Y h:i A') : null,
                        'actual_pickup_date' => $transaction->actual_pickup_date ? $transaction->actual_pickup_date->format('M d, Y h:i A') : null,
                        'delivery_date' => $transaction->delivery_date ? $transaction->delivery_date->format('M d, Y h:i A') : null,
                        'actual_delivery_date' => $transaction->actual_delivery_date ? $transaction->actual_delivery_date->format('M d, Y h:i A') : null,
                        'transaction_type' => $transaction->transaction_type,
                        'created_at' => $transaction->created_at ? $transaction->created_at->format('M d, Y h:i A') : null,
                        'created_by' => $transaction->user ? $transaction->user->name : null,
                        'started_by' => $transaction->startedBy ? $transaction->startedBy->name : null,
                        'finished_by' => $transaction->finishedBy ? $transaction->finishedBy->name : null,
                        'detergent' => $transaction->customer && is_array($transaction->customer->preferences) ? ($transaction->customer->preferences['detergent_type'] ?? null) : null,
                        'additional_inventory_items' => $transaction->additionalInventoryItems->map(function($item) {
                            return [
                                'id' => $item->id,
                                'name' => $item->name,
                                'quantity' => $item->pivot->quantity ?? null,
                                'unit' => $item->pivot->unit ?? null,
                            ];
                        })->values(),
                        'additional_services' => $transaction->additionalServices->map(function($s) {
                            return [
                                'id' => $s->id,
                                'service_type_id' => $s->service_type_id,
                                'service_type_name' => $s->serviceType ? $s->serviceType->name : null,
                                'price' => $s->price,
                                'note' => $s->note,
                            ];
                        })->values(),
                        'complaints' => $transaction->complaints->map(function($complaint) {
                            return [
                                'status' => $complaint->status,
                                'description' => $complaint->description,
                                'created_at' => $complaint->created_at->format('M d, Y h:i A')
                            ];
                        }),
                        'history_url' => route('transactions.history', $transaction->id),
                    ]
                ]);
            }

            return view('transactions.show', compact('transaction', 'inventoryItems', 'additionalItems'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Transaction not found or unauthorized', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
            ]);
            $services = ServiceType::where(function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            })->get();
            $inventoryItems = InventoryItem::where('branch_id', $user->branch_id)->get();
            return view('transactions.show', [
                'error' => 'Transaction not found or you do not have permission to view it.',
                'services' => $services,
                'inventoryItems' => $inventoryItems,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load transaction details', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
            ]);
            $services = ServiceType::where(function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            })->get();
            $inventoryItems = InventoryItem::where('branch_id', $user->branch_id)->get();
            return view('transactions.show', [
                'error' => 'Server error occurred while loading transaction details.',
                'services' => $services,
                'inventoryItems' => $inventoryItems,
            ]);
        }
    }

    /**
     * Handle inventory quantity transitions and send notifications when crossing threshold.
     * @param \App\Models\InventoryItem $item
     * @param float|int $oldQuantity
     * @param float|int $newQuantity
     */
    private function handleInventoryQuantityChange($item, $oldQuantity, $newQuantity)
    {
        // Diagnostic log to trace why notifications may not be inserted
        try {
            Log::info('handleInventoryQuantityChange called', [
                'item_id' => $item->id ?? null,
                'item_name' => $item->name ?? null,
                'branch_id' => $item->branch_id ?? null,
                'oldQuantity' => $oldQuantity,
                'newQuantity' => $newQuantity,
                'low_notified_at' => $item->low_notified_at ?? null,
            ]);
        } catch (\Exception $__e) {
            // swallow logging errors to avoid breaking flow
        }
        // If restored to >=20, clear low_notified_at
        if ($newQuantity >= 20) {
            if ($item->low_notified_at) {
                $item->low_notified_at = null;
                $item->save();
                // Also mark any existing low-inventory DB notifications referencing this item as read
                try {
                    $like = '%"id":' . $item->id . '%';
                    $updated = DB::table('notifications')
                        ->where('type', 'LowInventoryNotification')
                        ->whereNull('read_at')
                        ->where('data', 'like', $like)
                        ->update(['read_at' => now(), 'updated_at' => now()]);
                    Log::info('Marked low inventory notifications as read in transaction flow', ['item_id' => $item->id, 'rows_updated' => $updated]);
                } catch (\Exception $__e) {
                    Log::error('Failed to mark low inventory notifications as read in transaction flow: ' . $__e->getMessage(), ['item_id' => $item->id]);
                }
            }
            return;
        }

        // If it crossed from >=20 to <20 and hasn't been notified yet
        if ($oldQuantity >= 20 && $newQuantity < 20 && !$item->low_notified_at) {
            $branchId = $item->branch_id;
            $recipientUsers = User::whereIn('role', ['admin', 'admin_assistant'])
                ->where(function ($q) use ($branchId) {
                    $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                })->get();

            // If none found for branch, fallback to any admins/admin_assistants (global) so notifications are not dropped
            if ($recipientUsers->isEmpty()) {
                try {
                    Log::warning('No branch-specific recipients found for low inventory; falling back to all admins', ['branch_id' => $branchId, 'item_id' => $item->id ?? null]);
                } catch (\Exception $__e) {}
                $recipientUsers = User::whereIn('role', ['admin', 'admin_assistant'])->get();
            }

            // Final fallback: if still empty for any reason, pick first available user so notification is persisted
            if ($recipientUsers->isEmpty()) {
                try { Log::warning('No admins found at all; falling back to first user in users table', ['branch_id'=>$branchId,'item_id'=>$item->id ?? null]); } catch (\Exception $__e) {}
                $maybe = User::first();
                if ($maybe) { $recipientUsers = collect([$maybe]); }
            }

            // Log recipients for diagnostics
            try {
                Log::info('handleInventoryQuantityChange recipients', ['item_id' => $item->id ?? null, 'recipient_count' => $recipientUsers->count(), 'recipient_ids' => $recipientUsers->pluck('id')->values()->all()]);
            } catch (\Exception $__e) {
                // ignore
            }

            $emails = $recipientUsers->pluck('email')->filter()->unique();
            if ($emails->isNotEmpty()) {
                try {
                    Mail::to($emails->toArray())->send(new LowInventoryAlert(collect([$item])));
                } catch (\Exception $e) {
                    Log::error('Low inventory email failed in LaundryTransactionController: ' . $e->getMessage());
                }
            }

                    foreach ($recipientUsers as $recipientUser) {
                        $payload = [
                            'id' => (string) Str::uuid(),
                            'type' => 'LowInventoryNotification',
                            'notifiable_type' => 'App\\Models\\User',
                            'notifiable_id' => $recipientUser->id,
                            'data' => json_encode([
                                'message' => 'Low inventory item detected',
                                'audience' => 'admin_assistant',
                                'items' => [[
                                    'id' => $item->id,
                                    'name' => $item->name,
                                    'quantity' => $item->quantity,
                                ]]
                            ]),
                            'read_at' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        Log::info('Attempting to insert low inventory notification (txn)', ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                        try {
                            DB::table('notifications')->insert($payload);
                            Log::info('Inserted low inventory notification (txn)', ['recipient_id' => $recipientUser->id, 'notification_id' => $payload['id']]);
                        } catch (\Exception $e) {
                            Log::error('Failed to insert low inventory notification in LaundryTransactionController: ' . $e->getMessage(), ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                            try {
                                file_put_contents(storage_path('logs/notification_fallback.log'), '[' . now() . '] ' . json_encode(['error' => $e->getMessage(), 'recipient_id' => $recipientUser->id, 'payload' => $payload]) . PHP_EOL, FILE_APPEND | LOCK_EX);
                            } catch (\Exception $__e) {
                                Log::error('Failed to write notification fallback file (txn): ' . $__e->getMessage());
                            }
                        }
                    }

            $item->low_notified_at = now();
            $item->save();
        }
    }

    public function edit(LaundryTransaction $transaction)
    {
        $user = Auth::user();

        \Log::info('Edit method called', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_branch_id' => $user->branch_id,
            'transaction_id' => $transaction->id,
            'transaction_branch_id' => $transaction->branch_id,
        ]);

        // Ensure the transaction belongs to the user's branch (for staff)
        if ($user->role === 'staff' && $transaction->branch_id !== $user->branch_id) {
            \Log::error('Unauthorized attempt to edit transaction', [
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'user_branch_id' => $user->branch_id,
                'transaction_branch_id' => $transaction->branch_id,
            ]);
            return redirect()->route('transactions.index')->with('error', 'Unauthorized action.');
        }

        // Load related data
        $transaction->load('customer', 'serviceType', 'additionalInventoryItems');

        // Fetch service types for the user's branch
        $serviceTypes = ServiceType::where(function ($query) use ($user) {
            $query->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
        })->get();

        // Fetch inventory items for the user's branch
        $inventoryItems = InventoryItem::where('branch_id', $user->branch_id)->get();

        \Log::info('Edit Transaction Data', [
            'transaction' => $transaction->toArray(),
            'serviceTypes' => $serviceTypes->toArray(),
            'inventoryItems' => $inventoryItems->toArray(),
        ]);

        return view('transactions.edit', compact('transaction', 'serviceTypes', 'inventoryItems'));
    }

    public function update(Request $request, LaundryTransaction $transaction)
    {
        $user = Auth::user();
        $branchId = $user->branch_id;

        if (is_null($branchId)) {
            Log::error('Staff has no assigned branch', ['user_id' => $user->id]);
            return back()->withInput()->with('error', 'No branch assigned to your account.')->with('form_submitted', true);
        }

        // Log input data for debugging
        Log::info('Update transaction input', [
            'user_id' => $user->id,
            'transaction_id' => $transaction->id,
            'input' => $request->except(['_token', '_method']),
        ]);

        $rules = [
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{10,15}$/'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_gmail' => ['nullable', 'email', 'max:255'],
            'preferences.detergent_type' => ['nullable', 'in:hypoallergenic,regular,fragrance-free'],
            'customer_description' => ['nullable', 'string', 'max:1000'],
            'transaction_type' => ['required', 'in:pickup,delivery'],
            'date_time' => ['required', 'date', 'after:now'],
            'service_type_id' => ['required', 'exists:service_types,id'],
            'batches' => ['required', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'additional_items.*.inventory_id' => ['nullable', 'exists:inventory_items,id'],
            'additional_items.*.quantity' => ['nullable', 'numeric', 'min:0.01'],
            'additional_items.*.unit' => ['nullable', 'string', 'max:50'],
            'additional_services.*.service_type_id' => ['required', 'exists:service_types,id'],
            'additional_services.*.price' => ['required', 'numeric', 'min:0.01'],
            'additional_services.*.note' => ['nullable', 'string', 'max:1000'],
            'form_submitted' => ['required', 'in:1'],
        ];

        $validated = $request->validate($rules, [
            'phone_number.regex' => 'The phone number must be a valid number with 10 to 15 digits, optionally starting with a "+".',
            'amount.min' => 'The total cost must be greater than ₱0.00.',
            'date_time.after' => 'The date and time must be in the future.',
            'additional_items.*.quantity.min' => 'The quantity for additional items must be at least 0.01.',
            'additional_services.*.service_type_id.required' => 'The service type for additional services is required.',
            'additional_services.*.price.required' => 'The price for additional services is required.',
            'additional_services.*.price.min' => 'The price for additional services must be at least ₱0.01.',
        ]);

        // Conditional validation: require customer_address only when transaction_type === 'delivery'
        if ($request->input('transaction_type') === 'delivery') {
            $request->validate([
                'customer_address' => ['required', 'string', 'max:1000'],
            ], [
                'customer_address.required' => 'Customer address is required for delivery transactions.',
            ]);
        }

        DB::beginTransaction();
        try {
            // Find or update customer
            $customer = Customer::where('phone', $validated['phone_number'])->first();
            if (!$customer) {
                $customer = Customer::create([
                    'phone' => $validated['phone_number'],
                    'name' => $validated['customer_name'] ?? 'Unknown Customer',
                    'gmail' => $validated['customer_gmail'] ?? null,
                    'address' => $validated['customer_address'] ?? null,
                    'description' => $validated['customer_description'] ?? null,
                    'preferences' => ['detergent_type' => data_get($validated, 'preferences.detergent_type')],
                ]);
                Log::info('Created new customer during update', [
                    'customer_id' => $customer->id,
                    'phone' => $validated['phone_number'],
                ]);
            } else {
                $customer->update([
                    'name' => $validated['customer_name'] ?? $customer->name,
                    'gmail' => $validated['customer_gmail'] ?? $customer->gmail,
                    'address' => $validated['customer_address'] ?? $customer->address,
                    'description' => $validated['customer_description'] ?? $customer->description,
                    'preferences' => ['detergent_type' => data_get($validated, 'preferences.detergent_type') ?? data_get($customer->preferences, 'detergent_type')],
                ]);
            }

            // Update transaction
            $transaction->update([
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'service_type_id' => $validated['service_type_id'],
                'batches' => $validated['batches'],
                'amount' => $validated['amount'],
                'user_id' => $user->id,
                'branch_id' => $branchId,
                'transaction_type' => $validated['transaction_type'],
                'pickup_date' => $validated['transaction_type'] === 'pickup' ? $validated['date_time'] : null,
                'delivery_date' => $validated['transaction_type'] === 'delivery' ? $validated['date_time'] : null,
                'description' => $validated['customer_description'],
            ]);

            // Handle additional services
            $transaction->additionalServices()->delete(); // Remove old additional services
            if (isset($validated['additional_services'])) {
                Log::info('Processing additional services', ['additional_services' => $validated['additional_services']]);
                foreach ($validated['additional_services'] as $index => $additional) {
                    Log::info('Attempting to create additional service', [
                        'index' => $index,
                        'service_type_id' => $additional['service_type_id'],
                        'price' => $additional['price'],
                        'note' => $additional['note'] ?? null,
                    ]);
                    $service = \App\Models\AdditionalServiceTransaction::create([
                        'laundry_transaction_id' => $transaction->id,
                        'service_type_id' => $additional['service_type_id'],
                        'price' => $additional['price'],
                        'note' => $additional['note'] ?? null,
                    ]);
                    Log::info('Created additional service', [
                        'transaction_id' => $transaction->id,
                        'service_id' => $service->id,
                        'service_type_id' => $additional['service_type_id'],
                        'price' => $additional['price'],
                    ]);
                }
            } else {
                Log::info('No additional services provided in input');
            }

            // Restore existing additional inventory items back to inventory and detach them
            try {
                foreach ($transaction->additionalInventoryItems as $oldItem) {
                    $inventory = InventoryItem::where('id', $oldItem->id)
                        ->where('branch_id', $branchId)
                        ->lockForUpdate()
                        ->first();
                    if ($inventory) {
                        $restoreQty = $oldItem->pivot->quantity ?? 0;
                        $oldQty = $inventory->quantity;
                        $inventory->quantity = round($inventory->quantity + $restoreQty, 2);
                        $inventory->save();

                        InventoryHistory::create([
                            'inventory_item_id' => $inventory->id,
                            'user_id' => $user->id,
                            'action' => 'transaction_restoration_edit',
                            'quantity_change' => $restoreQty,
                            'new_quantity' => $inventory->quantity,
                            'unit' => $inventory->unit,
                            'notes' => "Restored {$restoreQty} {$inventory->unit} for transaction #{$transaction->id} before update",
                        ]);

                        try {
                            // Notify if this restoration caused a transition back above threshold
                            $this->handleInventoryQuantityChange($inventory, $oldQty, $inventory->quantity);
                        } catch (\Exception $__e) {
                            Log::error('Failed to handle inventory change during restoration in update: ' . $__e->getMessage());
                        }
                    }
                }
                // Detach all old additional items
                $transaction->additionalInventoryItems()->detach();
            } catch (\Exception $__e) {
                Log::error('Failed to restore/detach previous additional items during update: ' . $__e->getMessage());
                throw $__e;
            }

            // Handle new additional items from the request: deduct inventory and attach
            if (isset($validated['additional_items'])) {
                foreach ($validated['additional_items'] as $item) {
                    if (!empty($item['inventory_id']) && !empty($item['quantity'])) {
                        $inventoryItem = InventoryItem::where('id', $item['inventory_id'])
                            ->where('branch_id', $branchId)
                            ->lockForUpdate()
                            ->first();
                        if (!$inventoryItem) {
                            throw new \Exception("Selected inventory item (id={$item['inventory_id']}) not found for branch.");
                        }

                        $requested = floatval($item['quantity']);
                        if ($inventoryItem->quantity < $requested) {
                            throw new \Exception("Insufficient quantity for item: {$inventoryItem->name} in additional items.");
                        }

                        $oldQty = $inventoryItem->quantity;
                        $inventoryItem->quantity = round($inventoryItem->quantity - $requested, 2);
                        $inventoryItem->save();

                        // Handle low inventory transition notification for this item
                        try {
                            $this->handleInventoryQuantityChange($inventoryItem, $oldQty, $inventoryItem->quantity);
                        } catch (\Exception $e) {
                            Log::error('Failed to handle low inventory transition after deduct in transaction update (additional item): ' . $e->getMessage());
                        }

                        InventoryHistory::create([
                            'inventory_item_id' => $inventoryItem->id,
                            'user_id' => $user->id,
                            'action' => 'deduct',
                            'quantity_change' => -$requested,
                            'new_quantity' => $inventoryItem->quantity,
                            'unit' => $item['unit'] ?? $inventoryItem->unit,
                            'notes' => "Deducted for additional item in transaction #{$transaction->id} (update)",
                        ]);

                        $transaction->additionalInventoryItems()->attach($inventoryItem->id, [
                            'quantity' => $requested,
                            'unit' => $item['unit'] ?? $inventoryItem->unit,
                        ]);
                    }
                }
            } else {
                Log::info('No additional items provided in update input');
            }

            // Record transaction history
            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'customer_name' => $customer->name,
                'service_type_id' => $validated['service_type_id'],
                'batches' => $validated['batches'],
                'amount' => $validated['amount'],
                'description' => $validated['customer_description'],
                'status' => $transaction->status,
                'washing_status' => $transaction->washing_status,
                'transaction_type' => $validated['transaction_type'],
                'user_id' => $user->id,
                'action' => 'updated',
                'details' => 'Transaction updated by ' . $user->name,
            ]);

            DB::commit();
            Log::info('Transaction updated successfully', [
                'transaction_id' => $transaction->id,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
            ]);

            return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transaction update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
                'input' => $request->except(['_token', '_method']),
            ]);
            return back()->withInput()->with('error', 'Failed to update transaction: ' . $e->getMessage())->with('form_submitted', true);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $transaction = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->whereIn('status', ['Pending', 'Picked Up', 'Delivered'])
            ->firstOrFail();

        if (!$transaction->canTransitionTo('Canceled')) {
            Log::error('Invalid status transition to Canceled', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'current_status' => $transaction->status,
            ]);
            return back()->with('error', 'Cannot cancel this transaction.');
        }

        Log::info('Attempting to delete transaction', [
            'transaction_id' => $id,
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
        ]);

        DB::beginTransaction();
        try {
            foreach ($transaction->serviceType->inventoryItems as $item) {
                $totalDeduction = round($item->pivot->quantity * $transaction->batches, 2);
                $inventory = InventoryItem::where('id', $item->id)
                    ->where('branch_id', $user->branch_id)
                    ->lockForUpdate()
                    ->first();
                $inventory->quantity = round($inventory->quantity + $totalDeduction, 2);
                $inventory->save();

                InventoryHistory::create([
                    'inventory_item_id' => $inventory->id,
                    'user_id' => $user->id,
                    'action' => 'transaction_restoration',
                    'quantity_change' => $totalDeduction,
                    'new_quantity' => $inventory->quantity,
                    'unit' => $inventory->unit,
                    'notes' => "Restored {$totalDeduction} {$inventory->unit} for transaction #{$transaction->id} due to cancellation",
                ]);
            }

            foreach ($transaction->additionalInventoryItems as $item) {
                $inventory = InventoryItem::where('id', $item->id)
                    ->where('branch_id', $user->branch_id)
                    ->lockForUpdate()
                    ->first();
                $inventory->quantity = round($inventory->quantity + $item->pivot->quantity, 2);
                $inventory->save();

                InventoryHistory::create([
                    'inventory_item_id' => $inventory->id,
                    'user_id' => $user->id,
                    'action' => 'transaction_restoration',
                    'quantity_change' => $item->pivot->quantity,
                    'new_quantity' => $inventory->quantity,
                    'unit' => $inventory->unit,
                    'notes' => "Restored {$item->pivot->quantity} {$inventory->unit} for transaction #{$transaction->id} due to cancellation (additional item)",
                ]);
            }

            $originalPoints = floor($transaction->amount / 100);
            if ($originalPoints > 0) {
                $transaction->customer->decrement('loyalty_points', $originalPoints);
                Log::info('Loyalty points removed', [
                    'customer_id' => $transaction->customer->id,
                    'transaction_id' => $transaction->id,
                    'points' => $originalPoints,
                    'user_id' => $user->id,
                ]);
            }

            $transaction->update(['status' => 'Canceled']);

            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'action' => 'canceled',
                'details' => 'Transaction canceled',
                'customer_name' => $transaction->customer_name,
                'service_type_id' => $transaction->service_type_id,
                'batches' => $transaction->batches,
                'amount' => $transaction->amount,
                'description' => $transaction->description,
                'status' => 'Canceled',
                'washing_status' => $transaction->washing_status,
                'transaction_type' => $transaction->transaction_type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            Log::info('Transaction canceled successfully', [
                'transaction_id' => $id,
                'user_id' => $user->id,
            ]);

            return redirect()->route('transactions.index')
                ->with('success', 'Transaction canceled successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to cancel transaction', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'stack' => $e->getTraceAsString(),
            ]);
            return back()->with('error', $e->getMessage());
        }
    }

    public function startWashing($id)
    {
        $user = Auth::user();
        $transaction = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->whereIn('status', ['Pending', 'Picked Up', 'Delivered'])
            ->firstOrFail();

        if (!$transaction->canTransitionWashingStatusTo('In Progress')) {
            Log::error('Invalid washing status transition to In Progress', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'current_washing_status' => $transaction->washing_status,
            ]);
            return back()->with('error', 'Cannot start washing: Invalid washing status transition.');
        }

        Log::info('Attempting to mark clothes washing as In Progress', [
            'transaction_id' => $id,
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'current_status' => $transaction->status,
            'current_washing_status' => $transaction->washing_status,
        ]);

        DB::beginTransaction();
        try {
            $transaction->update([
                'washing_status' => 'In Progress',
                'started_by' => $user->id
            ]);

            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'action' => 'washing_started',
                'details' => 'Service marked as In Progress',
                'customer_name' => $transaction->customer_name,
                'service_type_id' => $transaction->service_type_id,
                'batches' => $transaction->batches,
                'amount' => $transaction->amount,
                'description' => $transaction->description,
                'status' => $transaction->status,
                'washing_status' => 'In Progress',
                'transaction_type' => $transaction->transaction_type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            Log::info('Service marked as In Progress successfully', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'washing_status' => 'In Progress',
            ]);

            if (request()->ajax()) {
                return response()->json([
                    'message' => 'Service marked as In Progress successfully!',
                    'transaction' => $transaction->fresh()->only(['id', 'washing_status', 'started_by']),
                ]);
            }

            return redirect()->route('transactions.index')
                ->with('success', 'Service marked as In Progress successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to mark clothes washing as In Progress', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'stack' => $e->getTraceAsString(),
            ]);
            return back()->with('error', $e->getMessage());
        }
    }

    public function finish($id)
    {
        $user = Auth::user();
        // Find transaction within user's branch and allowed statuses
        $transaction = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->whereIn('status', ['Pending', 'Picked Up', 'Delivered'])
            ->first();

        if (!$transaction) {
            Log::warning('Finish attempted but transaction not found or inaccessible', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'user_branch_id' => $user->branch_id,
            ]);
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Transaction not found or not accessible.'], 404);
            }
            return back()->with('error', 'Transaction not found or not accessible.');
        }

        if (!$transaction->canTransitionWashingStatusTo('Finished')) {
            Log::error('Invalid washing status transition to Finished', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'current_washing_status' => $transaction->washing_status,
            ]);
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Cannot finish washing: invalid washing status transition.'], 422);
            }
            return back()->with('error', 'Cannot finish washing: Invalid washing status transition.');
        }

        Log::info('Attempting to mark clothes washing as Finished', [
            'transaction_id' => $id,
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'current_status' => $transaction->status,
            'current_washing_status' => $transaction->washing_status,
        ]);

        DB::beginTransaction();
        try {
            $transaction->update([
                'washing_status' => 'Finished',
                'finished_by' => $user->id
            ]);

            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'action' => 'washing_finished',
                'details' => 'Service marked as Finished',
                'customer_name' => $transaction->customer_name,
                'service_type_id' => $transaction->service_type_id,
                'batches' => $transaction->batches,
                'amount' => $transaction->amount,
                'description' => $transaction->description,
                'status' => $transaction->status,
                'washing_status' => 'Finished',
                'transaction_type' => $transaction->transaction_type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            Log::info('Service marked as Finished successfully', [
                'transaction_id' => $id,
                'user_id' => $user->id,
                'washing_status' => 'Finished',
            ]);

            if (request()->ajax()) {
                return response()->json([
                    'message' => 'Service marked as Finished successfully!',
                    'transaction' => $transaction->fresh()->only(['id', 'washing_status', 'finished_by']),
                ]);
            }

            return redirect()->route('transactions.index')
                ->with('success', 'Service marked as Finished successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to mark clothes washing as Finished', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'stack' => $e->getTraceAsString(),
            ]);
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function markPickedUp($id)
{
    try {
        $user = Auth::user();
        $query = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->where('washing_status', 'Finished')
            ->where('transaction_type', 'pickup')
            ->whereNull('actual_pickup_date');

        Log::info('markPickedUp query', [
            'id' => $id,
            'user_id' => $user->id,
            'user_branch_id' => $user->branch_id,
            'query' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);

        $transaction = $query->first();
        if (!$transaction) {
            Log::error('Transaction not found or ineligible for pickup', [
                'id' => $id,
                'user_branch_id' => $user->branch_id,
                'existing_transaction' => LaundryTransaction::find($id) ? LaundryTransaction::find($id)->toArray() : null,
            ]);
            return response()->json(['error' => 'Transaction not found or not eligible for pickup.'], 404);
        }

        $updated = $transaction->update([
            'status' => 'Picked Up',
            'actual_pickup_date' => now(),
        ]);

        Log::info('markPickedUp update attempt', [
            'id' => $id,
            'updated' => $updated,
            'attributes' => $transaction->getAttributes(),
            'changes' => $transaction->getChanges(),
        ]);

        if (!$updated) {
            Log::error('Failed to update transaction', [
                'id' => $id,
                'attributes' => $transaction->getAttributes(),
            ]);
            return response()->json(['error' => 'Failed to update transaction.'], 500);
        }

        // Log transaction history
        TransactionHistory::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'action' => 'picked_up',
            'details' => 'Transaction marked as Picked Up',
            'customer_name' => $transaction->customer_name,
            'service_type_id' => $transaction->service_type_id,
            'batches' => $transaction->batches,
            'amount' => $transaction->amount,
            'description' => $transaction->description,
            'status' => 'Picked Up',
            'washing_status' => $transaction->washing_status,
            'transaction_type' => $transaction->transaction_type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (request()->ajax()) {
            return response()->json([
                'message' => 'Transaction marked as Picked Up successfully!',
                'actual_pickup_date' => $transaction->actual_pickup_date->format('M d, Y h:i A'),
                'transaction' => $transaction->fresh()->only(['id', 'status', 'washing_status', 'transaction_type']),
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaction marked as Picked Up successfully!');
    } catch (\Exception $e) {
        Log::error('Error in markPickedUp', [
            'id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        if (request()->ajax()) {
            return response()->json(['error' => 'Failed to mark transaction as picked up: ' . $e->getMessage()], 500);
        }
        return back()->with('error', 'Failed to mark transaction as picked up.')->withInput();
    }
}

public function markDelivered($id)
{
    try {
        $user = Auth::user();
        $query = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->where('washing_status', 'Finished')
            ->where('transaction_type', 'delivery')
            ->whereNull('actual_delivery_date');

        Log::info('markDelivered query', [
            'id' => $id,
            'user_id' => $user->id,
            'user_branch_id' => $user->branch_id,
            'query' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);

        $transaction = $query->first();
        if (!$transaction) {
            Log::error('Transaction not found or ineligible for delivery', [
                'id' => $id,
                'user_branch_id' => $user->branch_id,
            ]);
            return response()->json(['error' => 'Transaction not found or not eligible for delivery.'], 404);
        }

        $updated = $transaction->update([
            'status' => 'Delivered',
            'actual_delivery_date' => now(),
        ]);

        Log::info('markDelivered update attempt', [
            'id' => $id,
            'updated' => $updated,
            'attributes' => $transaction->getAttributes(),
        ]);

        if (!$updated) {
            Log::error('Failed to update transaction', [
                'id' => $id,
                'attributes' => $transaction->getAttributes(),
            ]);
            return response()->json(['error' => 'Failed to update transaction.'], 500);
        }

        // Log transaction history
        TransactionHistory::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'action' => 'delivered',
            'details' => 'Transaction marked as Delivered',
            'customer_name' => $transaction->customer_name,
            'service_type_id' => $transaction->service_type_id,
            'batches' => $transaction->batches,
            'amount' => $transaction->amount,
            'description' => $transaction->description,
            'status' => 'Delivered',
            'washing_status' => $transaction->washing_status,
            'transaction_type' => $transaction->transaction_type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (request()->ajax()) {
            return response()->json([
                'message' => 'Transaction marked as Delivered successfully!',
                'actual_delivery_date' => $transaction->actual_delivery_date->format('M d, Y h:i A'),
                'transaction' => $transaction->fresh()->only(['id', 'status', 'washing_status', 'transaction_type']),
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaction marked as Delivered successfully!');
    } catch (\Exception $e) {
        Log::error('Error in markDelivered', [
            'id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        if (request()->ajax()) {
            return response()->json(['error' => 'Failed to mark transaction as delivered: ' . $e->getMessage()], 500);
        }
        return back()->with('error', 'Failed to mark transaction as delivered.')->withInput();
    }
}

    public function getServiceItems(Request $request)
    {
        try {
            $serviceId = $request->query('service_type_id');
            if (!$serviceId) {
                return response()->json(['error' => 'Service type ID is required'], 400);
            }

            $user = Auth::user();
            $service = ServiceType::with(['inventoryItems' => function ($query) use ($user) {
                if ($user->role === 'staff' && !is_null($user->branch_id)) {
                    $query->where('branch_id', $user->branch_id);
                }
            }])->where('id', $serviceId)
                ->where(function ($query) use ($user) {
                    if ($user->role === 'staff' && !is_null($user->branch_id)) {
                        $query->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
                    }
                })->first();

            if (!$service) {
                return response()->json(['error' => 'Service not found'], 404);
            }

            $items = $service->inventoryItems->map(function ($item) {
                return [
                    'name' => $item->name,
                    'quantity' => $item->pivot->quantity,
                    'unit' => $item->pivot->unit,
                    'price' => $item->price,
                    'id' => $item->id
                ];
            });

            return response()->json([
                'price' => $service->price,
                'inventory_items' => $items
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch service items', ['error' => $e->getMessage(), 'service_id' => $serviceId]);
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    public function complain($id)
    {
        $transaction = LaundryTransaction::with(['customer', 'serviceType', 'complaints'])->findOrFail($id);
        return view('complaints.complaint', compact('transaction'));
    }

    public function createComplaint(Request $request, $id)
    {
        $user = Auth::user();
        $transaction = LaundryTransaction::where('id', $id)
            ->where('branch_id', $user->branch_id)
            ->firstOrFail();

        Log::info('Attempting to create complaint for transaction', [
            'transaction_id' => $id,
            'user_id' => $user->id,
            'form_data' => $request->all(),
        ]);

        $validated = $request->validate([
            'complaint' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            // Ensure required fields are present
            if (empty($transaction->id) || empty($transaction->customer_id)) {
                throw new \Exception('Missing transaction_id or customer_id');
            }
            $complaint = Complaint::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->customer_id,
                'complaint_text' => $validated['complaint'],
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$complaint || empty($complaint->id)) {
                throw new \Exception('Complaint not saved');
            }

            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'action' => 'complaint_added',
                'details' => "Complaint added: {$validated['complaint']}",
                'customer_name' => $transaction->customer_name,
                'service_type_id' => $transaction->service_type_id,
                'batches' => $transaction->batches,
                'amount' => $transaction->amount,
                        'description' => $transaction->description,
                        'status' => $transaction->status,
                        'washing_status' => $transaction->washing_status,
                        'transaction_type' => $transaction->transaction_type,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::commit();
                    Log::info('Complaint created successfully', [
                        'complaint_id' => $complaint->id,
                        'transaction_id' => $transaction->id,
                        'user_id' => $user->id,
                    ]);

                    if ($request->ajax()) {
                        return response()->json(['success' => true, 'message' => 'Complaint submitted successfully!']);
                    }
                    return redirect()->route('transactions.show', $transaction->id)
                        ->with('success', 'Complaint submitted successfully!');
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Failed to create complaint', [
                        'error' => $e->getMessage(),
                        'user_id' => $user->id,
                        'stack' => $e->getTraceAsString(),
                    ]);
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
                    }
                    return redirect()->route('transactions.show', $transaction->id)
                        ->with('error', 'Failed to submit complaint. Please try again.');
                }
        }

    public function history($id)
    {
        $transaction = LaundryTransaction::with(['transactionHistories.user', 'transactionHistories.serviceType'])
            ->findOrFail($id);
        $histories = $transaction->transactionHistories;
        return view('transactions.history', compact('transaction', 'histories'));
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        Log::info('Attempting to export transactions', [
            'user_id' => $user->id,
            'role' => $user->role,
            'branch_id' => $user->branch_id,
            'filters' => $request->all(),
        ]);

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date|before_or_equal:now',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'nullable|in:Pending,Picked Up,Delivered,Canceled',
        ]);

        $query = LaundryTransaction::with('branch', 'serviceType', 'customer', 'user', 'additionalInventoryItems', 'additionalServices.serviceType')
            ->orderBy('created_at', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if ($user->role === 'staff' && !is_null($user->branch_id)) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($request->filled('branch_id')) {
            $query->where('branch_id', $request->input('branch_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $transactions = $query->get();

        $csv = "ID,Customer,Service Type,Amount,Status,Transaction Type,Washing Status,Branch,Scheduled Pickup,Actual Pickup,Scheduled Delivery,Actual Delivery,Created At\n";
        foreach ($transactions as $transaction) {
            $csv .= sprintf(
                "%d,%s,%s,%.2f,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $transaction->id,
                $transaction->customer_name ?? $transaction->customer->name,
                $transaction->serviceType->name,
                $transaction->amount,
                $transaction->status,
                $transaction->transaction_type,
                $transaction->washing_status,
                $transaction->branch->name,
                $transaction->pickup_date ? $transaction->pickup_date->format('Y-m-d H:i:s') : 'N/A',
                $transaction->actual_pickup_date ? $transaction->actual_pickup_date->format('Y-m-d H:i:s') : 'N/A',
                $transaction->delivery_date ? $transaction->delivery_date->format('Y-m-d H:i:s') : 'N/A',
                $transaction->actual_delivery_date ? $transaction->actual_delivery_date->format('Y-m-d H:i:s') : 'N/A',
                $transaction->created_at
            );
        }

        $filename = 'transactions_export_' . now()->format('Ymd_His') . '.csv';
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    public function getClosestTransactionDate()
    {
        $user = Auth::user();
        if (!$user->branch_id) {
            Log::warning('User has no assigned branch for notification', ['user_id' => $user->id]);
            return null;
        }

        $closestTransaction = LaundryTransaction::where('branch_id', $user->branch_id)
            ->where('status', '!=', 'Canceled')
            ->where(function ($query) {
                $query->whereNotNull('pickup_date')
                      ->where('pickup_date', '>', now())
                      ->orWhere(function ($query) {
                          $query->whereNotNull('delivery_date')
                                ->where('delivery_date', '>', now());
                      });
            })
            ->select('id', 'customer_id', 'customer_name', 'pickup_date', 'delivery_date', 'transaction_type')
            ->orderByRaw('LEAST(COALESCE(pickup_date, delivery_date), COALESCE(delivery_date, pickup_date)) ASC')
            ->first();

        if (!$closestTransaction) {
            return null;
        }

        $closestDate = null;
        $type = $closestTransaction->transaction_type ?? (
            $closestTransaction->pickup_date && (!$closestTransaction->delivery_date || $closestTransaction->pickup_date <= $closestTransaction->delivery_date)
                ? 'pickup'
                : 'delivery'
        );

        if ($closestTransaction->pickup_date && $closestTransaction->delivery_date) {
            $closestDate = min($closestTransaction->pickup_date, $closestTransaction->delivery_date);
        } elseif ($closestTransaction->pickup_date) {
            $closestDate = $closestTransaction->pickup_date;
        } elseif ($closestTransaction->delivery_date) {
            $closestDate = $closestTransaction->delivery_date;
        }

        if (!$closestDate) {
            return null;
        }

        // Get customer name (prefer customer_name from transaction, fallback to customers table)
        $customerName = $closestTransaction->customer_name ?? 'Unknown Customer';
        if ($closestTransaction->customer_id) {
            $customer = Customer::find($closestTransaction->customer_id);
            $customerName = $customer->name ?? $customerName;
        }

        return [
            'transaction_id' => $closestTransaction->id,
            'date' => $closestDate,
            'formatted' => Carbon::parse($closestDate)->format('m/d/Y h:i A'),
            'type' => $type,
            'customer_name' => $customerName,
        ];
    }

    public function getUpcomingTransactions()
    {
        $user = Auth::user();
        // Only staff users should receive upcoming transaction notifications
        if ($user->role !== 'staff') {
            return response()->json([]);
        }

        $transactions = LaundryTransaction::where('branch_id', $user->branch_id)
            ->where('status', '!=', 'Canceled')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('pickup_date')
                      ->where('pickup_date', '>', now())
                      ->whereNull('actual_pickup_date');
                })
                ->orWhere(function ($q) {
                    $q->whereNotNull('delivery_date')
                      ->where('delivery_date', '>', now())
                      ->whereNull('actual_delivery_date');
                });
            })
            ->orderByRaw('LEAST(COALESCE(pickup_date, delivery_date), COALESCE(delivery_date, pickup_date)) ASC')
            ->get();

        $result = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'customer_id' => $transaction->customer_id,
                'customer_name' => $transaction->customer_name,
                'type' => $transaction->transaction_type,
                'washing_status' => $transaction->washing_status,
                'date' => $transaction->pickup_date ?? $transaction->delivery_date,
                'formatted' => $transaction->pickup_date ? $transaction->pickup_date->format('m/d/Y h:i A') : ($transaction->delivery_date ? $transaction->delivery_date->format('m/d/Y h:i A') : null),
            ];
        });

        return response()->json($result);
    }

    public function showImportPast()
    {
        $serviceTypes = ServiceType::all();
        $branches = Branch::orderBy('name')->get();
        return view('transactions.import_past', compact('serviceTypes', 'branches'));
    }


    public function importPast(Request $request)
{
    $user = auth()->user();
    $branchId = $user->branch_id;

    $request->validate([
        'csv_file' => 'required|file|mimes:csv,txt',
    ]);

    $path = $request->file('csv_file')->getRealPath();
    $rows = array_map('str_getcsv', file($path));
    $header = array_map('trim', array_shift($rows));

    $validStatuses = ['Pending', 'Finished', 'Delivered', 'Picked Up', 'Canceled'];
    $requiredFields = ['customer_name', 'service_type_id', 'amount', 'batches', 'status'];
    $validHeaders = array_merge($requiredFields, ['phone', 'pickup_date', 'delivery_date', 'actual_pickup_date', 'actual_delivery_date', 'created_at', 'updated_at', 'additional_services', 'additional_items', 'transaction_date']);

    // Validate CSV headers
    foreach ($requiredFields as $field) {
        if (!in_array($field, $header)) {
            \Log::error('Missing required CSV header', ['field' => $field]);
            return back()->with('error', "Missing required field: $field");
        }
    }

    DB::beginTransaction();
    try {
        foreach ($rows as $rowIndex => $row) {
            $data = array_combine($header, array_map('trim', $row));

            // Validate required fields
            foreach ($requiredFields as $field) {
                if (empty($data[$field]) && $data[$field] !== '0') {
                    throw new \Exception("Missing or empty required field '$field' in row " . ($rowIndex + 2));
                }
            }

            // Validate status
            $status = $data['status'] ?? 'Pending';
            if (!in_array($status, $validStatuses)) {
                \Log::warning('Invalid status in CSV, defaulting to Pending', [
                    'status' => $data['status'],
                    'row' => $rowIndex + 2,
                ]);
                $status = 'Pending';
            }
            $washingStatus = in_array($status, ['Delivered', 'Picked Up', 'Finished']) ? 'Finished' : 'Not Started';

            // Parse and validate created_at
            $createdAt = isset($data['created_at']) && !empty($data['created_at'])
                ? Carbon::parse($data['created_at'])->setTimezone('UTC')
                : now();
            if ($createdAt->year > 2024) {
                throw new \Exception("Invalid created_at date in row " . ($rowIndex + 2) . ". Date must be in 2024 or earlier.");
            }
            $updatedAt = $createdAt;

            // Parse transaction_date (if provided)
            $transactionDate = isset($data['transaction_date']) && !empty($data['transaction_date'])
                ? Carbon::parse($data['transaction_date'])->setTimezone('UTC')
                : null;
            if ($transactionDate && $transactionDate->year > 2024) {
                throw new \Exception("Invalid transaction_date in row " . ($rowIndex + 2) . ". Date must be in 2024 or earlier.");
            }

            \Log::info('Parsed CSV row', [
                'row' => $rowIndex + 2,
                'created_at' => $createdAt,
                'transaction_date' => $transactionDate,
            ]);

            // Find or create customer
            $customer = Customer::where('phone', $data['phone'] ?? null)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'phone' => $data['phone'] ?? 'N/A-' . uniqid(),
                    'name' => $data['customer_name'],
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);
            } else {
                $customer->update([
                    'name' => $data['customer_name'],
                    'updated_at' => $updatedAt,
                ]);
            }

            // Validate service type
            $serviceType = ServiceType::find($data['service_type_id']);
            if (!$serviceType) {
                throw new \Exception("Invalid service_type_id in row " . ($rowIndex + 2));
            }
            if ($serviceType->branch_id && $serviceType->branch_id != $branchId) {
                throw new \Exception("Service type in row " . ($rowIndex + 2) . " does not belong to your branch.");
            }

            // Create transaction
            $transaction = LaundryTransaction::create([
                'customer_id' => $customer->id,
                'customer_name' => $data['customer_name'],
                'service_type_id' => $data['service_type_id'],
                'batches' => (int)$data['batches'],
                'amount' => (float)$data['amount'],
                'user_id' => $user->id,
                'branch_id' => $branchId,
                'status' => $status,
                'washing_status' => $washingStatus,
                'transaction_type' => !empty($data['pickup_date']) ? 'pickup' : (!empty($data['delivery_date']) ? 'delivery' : null),
                'pickup_date' => !empty($data['pickup_date']) ? Carbon::parse($data['pickup_date']) : null,
                'delivery_date' => !empty($data['delivery_date']) ? Carbon::parse($data['delivery_date']) : null,
                'actual_pickup_date' => !empty($data['actual_pickup_date']) ? Carbon::parse($data['actual_pickup_date']) : null,
                'actual_delivery_date' => !empty($data['actual_delivery_date']) ? Carbon::parse($data['actual_delivery_date']) : null,
                'transaction_date' => $transactionDate, // Added (if column exists)
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            \Log::info('Transaction created from CSV', [
                'transaction_id' => $transaction->id,
                'created_at' => $transaction->created_at,
                'transaction_date' => $transaction->transaction_date,
            ]);

            // Handle additional services
            if (!empty($data['additional_services'])) {
                $additionalServices = json_decode($data['additional_services'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($additionalServices)) {
                    foreach ($additionalServices as $service) {
                        if (!empty($service['service_type_id']) && !empty($service['price'])) {
                            \App\Models\AdditionalServiceTransaction::create([
                                'laundry_transaction_id' => $transaction->id,
                                'service_type_id' => $service['service_type_id'],
                                'price' => $service['price'],
                                'note' => $service['note'] ?? null,
                                'created_at' => $createdAt,
                                'updated_at' => $updatedAt,
                            ]);
                        }
                    }
                } else {
                    \Log::warning('Invalid JSON in additional_services', [
                        'row' => $rowIndex + 2,
                        'additional_services' => $data['additional_services'],
                    ]);
                }
            }

            // Handle additional items
            if (!empty($data['additional_items'])) {
                $additionalItems = json_decode($data['additional_items'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($additionalItems)) {
                    foreach ($additionalItems as $item) {
                        if (!empty($item['inventory_id']) && !empty($item['quantity'])) {
                            $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                            $transaction->additionalInventoryItems()->attach($inventoryItem->id, [
                                'quantity' => $item['quantity'],
                                'unit' => $item['unit'] ?? $inventoryItem->unit,
                                'created_at' => $createdAt,
                                'updated_at' => $updatedAt,
                            ]);
                        }
                    }
                } else {
                    \Log::warning('Invalid JSON in additional_items', [
                        'row' => $rowIndex + 2,
                        'additional_items' => $data['additional_items'],
                    ]);
                }
            }

            // Record transaction history
            TransactionHistory::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'action' => 'imported',
                'details' => 'Transaction imported via CSV',
                'customer_name' => $data['customer_name'],
                'service_type_id' => $data['service_type_id'],
                'batches' => (int)$data['batches'],
                'amount' => (float)$data['amount'],
                'status' => $status,
                'washing_status' => $washingStatus,
                'transaction_type' => !empty($data['pickup_date']) ? 'pickup' : (!empty($data['delivery_date']) ? 'delivery' : null),
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);
        }

        DB::commit();
    return redirect()->route('transactions.importPastPage')->with('success', 'CSV imported successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('CSV import failed', [
            'error' => $e->getMessage(),
            'row' => $rowIndex + 2,
            'input' => $data ?? null,
        ]);
        return back()->with('error', 'CSV import failed: ' . $e->getMessage());
    }
}

    public function importPastManual(Request $request)
{
    $user = auth()->user();
    $branchId = $user->branch_id;

    $validated = $request->validate([
        'created_at' => ['required', 'date', 'before_or_equal:2024-12-31 23:59:59'],
        'transaction_date' => ['required', 'date', 'before_or_equal:2024-12-31'],
        'customer_name' => ['required', 'string', 'max:255'],
        'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9]{10,15}$/'],
        'service_type_id' => ['required', 'exists:service_types,id'],
        'amount' => ['required', 'numeric', 'min:0.01'],
        'batches' => ['required', 'integer', 'min:1'],
        'status' => ['required', 'in:Pending,Finished,Delivered,Picked Up,Canceled'],
        'pickup_date' => ['nullable', 'date'],
        'delivery_date' => ['nullable', 'date'],
        'actual_pickup_date' => ['nullable', 'date'],
        'actual_delivery_date' => ['nullable', 'date'],
        'additional_services.*.service_type_id' => ['nullable', 'exists:service_types,id'],
        'additional_services.*.price' => ['nullable', 'numeric', 'min:0.01'],
        'additional_services.*.note' => ['nullable', 'string', 'max:1000'],
    ], [
        'phone.regex' => 'The phone number must be a valid number with 10 to 15 digits, optionally starting with a "+".',
        'created_at.before_or_equal' => 'The created at date must be in 2024 or earlier.',
        'transaction_date.before_or_equal' => 'The transaction date must be in 2024 or earlier.',
    ]);

    \Log::info('Validated input for manual import', [
        'user_id' => $user->id,
        'created_at' => $validated['created_at'],
        'transaction_date' => $validated['transaction_date'],
    ]);

    DB::beginTransaction();
    try {
        $createdAt = Carbon::parse($validated['created_at'])->setTimezone('UTC');
        $transactionDate = Carbon::parse($validated['transaction_date'])->setTimezone('UTC');
        \Log::info('Parsed dates', ['created_at' => $createdAt, 'transaction_date' => $transactionDate]);

        // Find or create customer
        $customer = Customer::where('phone', $validated['phone'] ?? null)->first();
        if (!$customer) {
            $customer = Customer::create([
                'phone' => $validated['phone'] ?? 'N/A-' . uniqid(),
                'name' => $validated['customer_name'],
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        // Validate service type
        $serviceType = ServiceType::findOrFail($validated['service_type_id']);
        if ($serviceType->branch_id && $serviceType->branch_id != $branchId) {
            throw new \Exception("Selected service type does not belong to your branch.");
        }

        // Determine washing status
        $washingStatus = in_array($validated['status'], ['Delivered', 'Picked Up', 'Finished']) ? 'Finished' : 'Not Started';

        // Create transaction
        $transaction = LaundryTransaction::create([
            'customer_id' => $customer->id,
            'customer_name' => $validated['customer_name'],
            'service_type_id' => $validated['service_type_id'],
            'batches' => $validated['batches'],
            'amount' => $validated['amount'],
            'user_id' => $user->id,
            'branch_id' => $branchId,
            'status' => $validated['status'],
            'washing_status' => $washingStatus,
            'transaction_type' => !empty($validated['pickup_date']) ? 'pickup' : (!empty($validated['delivery_date']) ? 'delivery' : null),
            'pickup_date' => !empty($validated['pickup_date']) ? Carbon::parse($validated['pickup_date']) : null,
            'delivery_date' => !empty($validated['delivery_date']) ? Carbon::parse($validated['delivery_date']) : null,
            'actual_pickup_date' => !empty($validated['actual_pickup_date']) ? Carbon::parse($validated['actual_pickup_date']) : null,
            'actual_delivery_date' => !empty($validated['actual_delivery_date']) ? Carbon::parse($validated['actual_delivery_date']) : null,
            'transaction_date' => $transactionDate, // Added (if column exists)
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        \Log::info('Transaction created', [
            'transaction_id' => $transaction->id,
            'created_at' => $transaction->created_at,
            'transaction_date' => $transaction->transaction_date,
        ]);

        // Handle additional services
        if (isset($validated['additional_services'])) {
            foreach ($validated['additional_services'] as $service) {
                if (!empty($service['service_type_id']) && !empty($service['price'])) {
                    \App\Models\AdditionalServiceTransaction::create([
                        'laundry_transaction_id' => $transaction->id,
                        'service_type_id' => $service['service_type_id'],
                        'price' => $service['price'],
                        'note' => $service['note'] ?? null,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }

        // Record transaction history
        TransactionHistory::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'action' => 'imported_manual',
            'details' => 'Transaction imported manually',
            'customer_name' => $validated['customer_name'],
            'service_type_id' => $validated['service_type_id'],
            'batches' => $validated['batches'],
            'amount' => $validated['amount'],
            'status' => $validated['status'],
            'washing_status' => $washingStatus,
            'transaction_type' => !empty($validated['pickup_date']) ? 'pickup' : (!empty($validated['delivery_date']) ? 'delivery' : null),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        DB::commit();
    return redirect()->route('transactions.importPastPage')->with('success', 'Transaction added successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Manual import failed', ['error' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);
        return back()->withInput()->with('error', 'Failed to add transaction: ' . $e->getMessage());
    }
}

    public function downloadTemplate()
{
    $csv = "customer_name,phone,service_type_id,amount,batches,status,pickup_date,delivery_date,actual_pickup_date,actual_delivery_date,created_at,transaction_date,additional_services,additional_items\n";
    $csv .= "John Doe,+1234567890,1,100.00,2,Pending,2024-01-01 10:00:00,2024-01-02 10:00:00,2024-01-01 12:00:00,2024-01-02 12:00:00,2024-01-01 00:00:00,2024-01-01 00:00:00,\"[{\"service_type_id\":2,\"price\":50.00,\"note\":\"Extra cleaning\"}]\",\"[{\"inventory_id\":1,\"quantity\":0.5,\"unit\":\"kg\"}]\"\n";

    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="past_transactions_template.csv"');
}

    public function respond($transactionId, $complaintId)
    {
        $transaction = \App\Models\LaundryTransaction::findOrFail($transactionId);
        $complaint = $transaction->complaints()->findOrFail($complaintId);

        if (!in_array(auth()->user()->role, ['admin', 'admin_assistant'])) {
            abort(403);
        }

        return view('complaints.respond', compact('transaction', 'complaint'));
    }

    public function submitResponse(Request $request, $transactionId, $complaintId)
    {
        $transaction = \App\Models\LaundryTransaction::findOrFail($transactionId);
        $complaint = $transaction->complaints()->findOrFail($complaintId);

        if (!in_array(auth()->user()->role, ['admin', 'admin_assistant'])) {
            abort(403);
        }

        $request->validate([
            'response' => 'required|string',
            'status' => 'required|in:Pending,Resolved,Closed',
        ]);

        $complaint->response = $request->response;
        $complaint->status = $request->status;
        $complaint->responded_by = auth()->user()->id;
        $complaint->responded_at = now();
        $complaint->save();

        return redirect()->route('transactions.complaints', $transactionId)
            ->with('success', 'Complaint responded successfully.');
    }

    public function complaints($transactionId)
    {
        $transaction = \App\Models\LaundryTransaction::with('complaints')->findOrFail($transactionId);
        return view('complaints.complaint', compact('transaction'));
    }
}