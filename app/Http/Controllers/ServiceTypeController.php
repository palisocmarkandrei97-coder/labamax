<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use App\Models\InventoryItem;
use App\Models\Branch;
use App\Models\InventoryServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ServiceTypeController extends Controller
{
   public function index()
{
    $user = Auth::user();

    // Get branches depending on user role
    $branches = $user->role === 'admin'
        ? Branch::all()
        : Branch::where('id', $user->branch_id)->get();

    // Get services with branch filtering
    $services = ServiceType::with('branch')
        ->when($user->role !== 'admin', function ($query) use ($user) {
            $query->where('branch_id', $user->branch_id);
        })
        ->get();

    // Group services by branch
    $servicesByBranch = $branches->mapWithKeys(function ($branch) use ($services) {
        return [
            $branch->id => [
                'branch' => $branch,
                'services' => $services->where('branch_id', $branch->id)
            ]
        ];
    });

    // Fetch inventory items (needed for modal select)
    $inventoryItems = InventoryItem::all(); // or your correct model name

    return view('services.index', compact('servicesByBranch', 'branches', 'inventoryItems'));
}


    public function create()
    {
        $user = Auth::user();
        $branches = $user->role === 'admin' ? Branch::all() : Branch::where('id', $user->branch_id)->get();

        if ($user->role === 'admin') {
            // Only show unique items by name for admin
            $inventoryItems = InventoryItem::all()->unique('name');
        } else {
            $inventoryItems = InventoryItem::where('branch_id', $user->branch_id)->get();
        }

        return view('services.create', compact('branches', 'inventoryItems'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'admin_assistant'])) {
            Log::warning('Unauthorized attempt to create service', ['user_id' => $user->id]);
            abort(403, 'Unauthorized action: Only admins and admin assistants can create services.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'branch_id' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user->role === 'admin_assistant') {
                        if ($value !== $user->branch_id) {
                            $fail('Admin assistants can only create services for their assigned branch.');
                        }
                    } else {
                        $validBranches = array_merge(['all'], Branch::pluck('id')->toArray());
                        if (!in_array($value, $validBranches)) {
                            $fail('Invalid branch ID.');
                        }
                    }
                },
            ],
            'inventory_items' => 'nullable|array',
            'inventory_items.*.inventory_id' => [
                'nullable',
                'exists:inventory_items,id',
                function ($attribute, $value, $fail) use ($user) {
                    if ($value && $user->role === 'admin_assistant') {
                        $item = InventoryItem::find($value);
                        if ($item && $item->branch_id !== $user->branch_id) {
                            $fail('Admin assistants can only select inventory items from their assigned branch.');
                        }
                    }
                },
            ],
            'inventory_items.*.quantity' => 'nullable|numeric|min:0.01',
            'inventory_items.*.unit' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $branchIds = $user->role === 'admin' && $validated['branch_id'] === 'all' ? Branch::pluck('id')->toArray() : [$validated['branch_id']];

            // Only process inventory items if provided
            $inventoryItems = [];
            if (!empty($validated['inventory_items'])) {
                $inventoryItems = InventoryItem::whereIn('branch_id', $branchIds)
                    ->select('id', 'name', 'unit', 'branch_id')
                    ->get()
                    ->groupBy('name');

                // Validate inventory items
                foreach ($validated['inventory_items'] as $index => $item) {
                    if (empty($item['inventory_id'])) {
                        continue; // Skip empty items
                    }
                    $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                    if ($inventoryItem->unit !== $item['unit']) {
                        throw new \Exception("Unit for item '{$inventoryItem->name}' does not match. Expected '{$inventoryItem->unit}', got '{$item['unit']}'.");
                    }
                    if ($user->role === 'admin' && $validated['branch_id'] === 'all') {
                        // Ensure item exists in all branches
                        $itemBranches = $inventoryItems[$inventoryItem->name] ?? [];
                        $itemBranchIds = $itemBranches->pluck('branch_id')->toArray();
                        $missingBranches = array_diff($branchIds, $itemBranchIds);
                        if (!empty($missingBranches)) {
                            $missingNames = Branch::whereIn('id', $missingBranches)->pluck('name')->toArray();
                            throw new \Exception("Inventory item '{$inventoryItem->name}' is not available in branch(es): " . implode(', ', $missingNames));
                        }
                    } else {
                        // Check for single branch
                        $exists = InventoryItem::where('id', $item['inventory_id'])
                            ->where('branch_id', $validated['branch_id'])
                            ->exists();
                        if (!$exists) {
                            $branch = Branch::find($validated['branch_id']);
                            throw new \Exception("Inventory item '{$inventoryItem->name}' does not exist in branch '{$branch->name}'.");
                        }
                    }
                }
            }

            // Create service for each branch
            foreach ($branchIds as $branchId) {
                $service = ServiceType::create([
                    'name' => $validated['name'],
                    'price' => $validated['price'],
                    'description' => $validated['description'],
                    'branch_id' => $branchId,
                ]);

                if (!empty($validated['inventory_items'])) {
                    foreach ($validated['inventory_items'] as $item) {
                        if (empty($item['inventory_id'])) {
                            continue; // Skip empty items
                        }
                        $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                        // Map to branch-specific inventory_id
                        $branchItem = $inventoryItems[$inventoryItem->name]->where('branch_id', $branchId)->first();
                        if (!$branchItem) {
                            $branch = Branch::find($branchId);
                            throw new \Exception("Inventory item '{$inventoryItem->name}' does not exist in branch '{$branch->name}'.");
                        }
                        $service->inventoryItems()->attach($branchItem->id, [
                            'quantity' => $item['quantity'],
                            'unit' => $item['unit'],
                        ]);
                    }
                }

                Log::info('Service created', [
                    'user_id' => $user->id,
                    'service_id' => $service->id,
                    'branch_id' => $branchId,
                    'inventory_items' => $validated['inventory_items'] ?? [],
                ]);
            }

            DB::commit();
            return redirect()->route('services.index')->with('success', 'Service(s) created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create service', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to create service: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(ServiceType $service)
    {
        $user = Auth::user();

        if ($user->role === 'admin_assistant' && $service->branch_id !== $user->branch_id) {
            Log::warning('Admin assistant attempted to edit service from unauthorized branch', [
                'user_id' => $user->id,
                'service_id' => $service->id,
            ]);
            abort(403, 'Unauthorized action: Admin assistants can only edit services in their assigned branch.');
        }

        $branches = $user->role === 'admin' ? Branch::all() : Branch::where('id', $user->branch_id)->get();
        $inventoryItems = InventoryItem::where('branch_id', $service->branch_id)->get();
        // Preserve branch_tab so modal forms can return to the same tab
        $branchTab = request()->query('branch_tab', $service->branch_id);
        return view('services.edit', compact('service', 'branches', 'inventoryItems', 'branchTab'));
    }

    public function update(Request $request, ServiceType $service)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'admin_assistant'])) {
            Log::warning('Unauthorized attempt to update service', ['user_id' => $user->id]);
            abort(403, 'Unauthorized action: Only admins and admin assistants can update services.');
        }

        if ($user->role === 'admin_assistant' && $service->branch_id !== $user->branch_id) {
            Log::warning('Admin assistant attempted to update service from unauthorized branch', [
                'user_id' => $user->id,
                'service_id' => $service->id,
            ]);
            abort(403, 'Unauthorized action: Admin assistants can only update services in their assigned branch.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'branch_id' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user->role === 'admin_assistant') {
                        if ($value !== $user->branch_id) {
                            $fail('Admin assistants can only update services for their assigned branch.');
                        }
                    } else {
                        $validBranches = array_merge(['all'], Branch::pluck('id')->toArray());
                        if (!in_array($value, $validBranches)) {
                            $fail('Invalid branch ID.');
                        }
                    }
                },
            ],
            'inventory_items' => 'nullable|array',
            'inventory_items.*.inventory_id' => [
                'nullable',
                'exists:inventory_items,id',
                function ($attribute, $value, $fail) use ($user) {
                    if ($value && $user->role === 'admin_assistant') {
                        $item = InventoryItem::find($value);
                        if ($item && $item->branch_id !== $user->branch_id) {
                            $fail('Admin assistants can only select inventory items from their assigned branch.');
                        }
                    }
                },
            ],
            'inventory_items.*.quantity' => 'nullable|numeric|min:0.01',
            'inventory_items.*.unit' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $branchIds = $user->role === 'admin' && $validated['branch_id'] === 'all' ? Branch::pluck('id')->toArray() : [$validated['branch_id']];

            // Only process inventory items if provided
            $inventoryItems = [];
            if (!empty($validated['inventory_items'])) {
                $inventoryItems = InventoryItem::whereIn('branch_id', $branchIds)
                    ->select('id', 'name', 'unit', 'branch_id')
                    ->get()
                    ->groupBy('name');

                // Validate inventory items
                foreach ($validated['inventory_items'] as $index => $item) {
                    if (empty($item['inventory_id'])) {
                        continue; // Skip empty items
                    }
                    $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                    if ($inventoryItem->unit !== $item['unit']) {
                        throw new \Exception("Unit for item '{$inventoryItem->name}' does not match. Expected '{$inventoryItem->unit}', got '{$item['unit']}'.");
                    }
                    if ($user->role === 'admin' && $validated['branch_id'] === 'all') {
                        $itemBranches = $inventoryItems[$inventoryItem->name] ?? [];
                        $itemBranchIds = $itemBranches->pluck('branch_id')->toArray();
                        $missingBranches = array_diff($branchIds, $itemBranchIds);
                        if (!empty($missingBranches)) {
                            $missingNames = Branch::whereIn('id', $missingBranches)->pluck('name')->toArray();
                            throw new \Exception("Inventory item '{$inventoryItem->name}' is not available in branch(es): " . implode(', ', $missingNames));
                        }
                    } else {
                        $exists = InventoryItem::where('id', $item['inventory_id'])
                            ->where('branch_id', $validated['branch_id'])
                            ->exists();
                        if (!$exists) {
                            $branch = Branch::find($validated['branch_id']);
                            throw new \Exception("Inventory item '{$inventoryItem->name}' does not exist in branch '{$branch->name}'.");
                        }
                    }
                }
            }

            if ($user->role === 'admin' && $validated['branch_id'] === 'all') {
                $service->inventoryItems()->detach();
                $service->delete();

                foreach ($branchIds as $branchId) {
                    $newService = ServiceType::create([
                        'name' => $validated['name'],
                        'price' => $validated['price'],
                        'description' => $validated['description'],
                        'branch_id' => $branchId,
                    ]);

                    if (!empty($validated['inventory_items'])) {
                        $inventoryData = [];
                        foreach ($validated['inventory_items'] as $item) {
                            if (empty($item['inventory_id'])) {
                                continue; // Skip empty items
                            }
                            $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                            $branchItem = $inventoryItems[$inventoryItem->name]->where('branch_id', $branchId)->first();
                            if (!$branchItem) {
                                $branch = Branch::find($branchId);
                                throw new \Exception("Inventory item '{$inventoryItem->name}' does not exist in branch '{$branch->name}'.");
                            }
                            $inventoryData[$branchItem->id] = [
                                'quantity' => $item['quantity'],
                                'unit' => $item['unit'],
                            ];
                        }
                        $newService->inventoryItems()->sync($inventoryData);
                    }

                    Log::info('Service created for all branches', [
                        'user_id' => $user->id,
                        'service_id' => $newService->id,
                        'branch_id' => $branchId,
                        'inventory_items' => $validated['inventory_items'] ?? [],
                    ]);
                }
            } else {
                $service->update([
                    'name' => $validated['name'],
                    'price' => $validated['price'],
                    'description' => $validated['description'],
                    'branch_id' => $validated['branch_id'],
                ]);

                if (!empty($validated['inventory_items'])) {
                    $inventoryData = [];
                    foreach ($validated['inventory_items'] as $item) {
                        if (empty($item['inventory_id'])) {
                            continue; // Skip empty items
                        }
                        $inventoryItem = InventoryItem::findOrFail($item['inventory_id']);
                        $inventoryData[$item['inventory_id']] = [
                            'quantity' => $item['quantity'],
                            'unit' => $item['unit'],
                        ];
                    }
                    $service->inventoryItems()->sync($inventoryData);
                } else {
                    $service->inventoryItems()->sync([]); // Clear inventory items if none provided
                }

                Log::info('Service updated', [
                    'user_id' => $user->id,
                    'service_id' => $service->id,
                    'inventory_items' => $validated['inventory_items'] ?? [],
                ]);
            }

            DB::commit();
            // If AJAX request, return JSON so client can update the row in-place
            if ($request->ajax() || $request->wantsJson()) {
                $service->refresh();
                return response()->json([
                    'success' => true,
                    'service' => [
                        'id' => $service->id,
                        'name' => $service->name,
                        'price' => $service->price,
                        'price_formatted' => '₱' . number_format($service->price, 2),
                        'branch_id' => $service->branch_id,
                        'branch_name' => $service->branch ? $service->branch->name : 'N/A',
                        'description' => $service->description,
                    ]
                ]);
            }

            // Preserve branch_tab when redirecting after non-AJAX update
            $branchTab = $request->input('branch_tab') ?? $service->branch_id;
            return redirect()->route('services.index', ['branch_tab' => $branchTab])->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update service', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to update service: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(ServiceType $service)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'admin_assistant'])) {
            Log::warning('Unauthorized attempt to delete service', ['user_id' => $user->id]);
            abort(403, 'Unauthorized action: Only admins and admin assistants can delete services.');
        }

        if ($user->role === 'admin_assistant' && $service->branch_id !== $user->branch_id) {
            Log::warning('Admin assistant attempted to delete service from unauthorized branch', [
                'user_id' => $user->id,
                'service_id' => $service->id,
            ]);
            abort(403, 'Unauthorized action: Admin assistants can only delete services in their assigned branch.');
        }

        $service->inventoryItems()->detach();
        $service->delete();
        $branchTab = request()->input('branch_tab') ?? $service->branch_id;
        return redirect()->route('services.index', ['branch_tab' => $branchTab])->with('success', 'Service deleted successfully.');
    }

    public function getInventoryItemsByBranch(Request $request)
    {
        try {
            // Verify request method
            if ($request->method() !== 'GET') {
                Log::warning('Invalid method for inventory items request', [
                    'method' => $request->method(),
                    'user_id' => Auth::id(),
                    'branch_id' => $request->query('branch_id')
                ]);
                return response()->json(['error' => 'Method not allowed'], 405);
            }

            $branchId = $request->query('branch_id');

            if (!$branchId) {
                Log::warning('No branch_id provided in request', ['user_id' => Auth::id()]);
                return response()->json(['error' => 'Branch ID is required'], 400);
            }

            $branches = Branch::all();
            if ($branches->isEmpty()) {
                Log::warning('No branches found in database', ['user_id' => Auth::id()]);
                return response()->json(['error' => 'No branches available'], 404);
            }

            $branchIds = $branches->pluck('id')->toArray();
            $branchMap = $branches->keyBy('id')->map(fn($b) => $b->name)->toArray();

            if ($branchId === 'all') {
                // Get all items, with availability info
                $inventoryItems = InventoryItem::select('id', 'name', 'unit', 'quantity', 'price', 'branch_id')
                    ->get();
                if ($inventoryItems->isEmpty()) {
                    Log::warning('No inventory items found for all branches', ['user_id' => Auth::id()]);
                    return response()->json([]);
                }

                $inventoryItems = $inventoryItems->groupBy(function ($item) {
                    return strtolower(trim($item->name));
                })->map(function ($group) use ($branchIds, $branchMap) {
                    $firstItem = $group->first();
                    $branchIdsForItem = $group->pluck('branch_id')->toArray();
                    $missingBranches = array_diff($branchIds, $branchIdsForItem);
                    $idsByBranch = $group->pluck('id', 'branch_id')->toArray();
                    return [
                        'id' => $firstItem->id,
                        'name' => $firstItem->name,
                        'unit' => $firstItem->unit,
                        'quantity' => $firstItem->quantity,
                        'price' => $firstItem->price ?? null,
                        'branches' => $branchIdsForItem,
                        'branch_names' => array_map(fn($id) => $branchMap[$id] ?? 'Unknown', $branchIdsForItem),
                        'missing_branches' => array_values($missingBranches),
                        'missing_branch_names' => array_map(fn($id) => $branchMap[$id] ?? 'Unknown', $missingBranches),
                        'branch_ids' => $idsByBranch,
                    ];
                })->values();

                Log::info('Fetched all inventory items with availability for all branches', [
                    'user_id' => Auth::id(),
                    'count' => $inventoryItems->count(),
                    'items' => $inventoryItems->toArray()
                ]);
                return response()->json($inventoryItems);
            }

            if (!in_array($branchId, $branchIds)) {
                Log::warning('Invalid branch ID provided', ['branch_id' => $branchId, 'user_id' => Auth::id()]);
                return response()->json(['error' => 'Invalid branch ID'], 404);
            }

            $inventoryItems = InventoryItem::where('branch_id', $branchId)
                ->select('id', 'name', 'unit', 'quantity', 'price')
                ->get();
            if ($inventoryItems->isEmpty()) {
                Log::warning('No inventory items found for branch', ['branch_id' => $branchId, 'user_id' => Auth::id()]);
                return response()->json([]);
            }

            $inventoryItems = $inventoryItems->map(function ($item) use ($branchId) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'unit' => $item->unit,
                    'quantity' => $item->quantity,
                    'price' => $item->price ?? null,
                    'branches' => [$item->branch_id],
                    'branch_names' => [Branch::find($item->branch_id)->name ?? 'Unknown'],
                    'missing_branches' => [],
                    'missing_branch_names' => [],
                    'branch_ids' => [$item->branch_id => $item->id],
                ];
            });

            Log::info('Fetched inventory items', [
                'branch_id' => $branchId,
                'user_id' => Auth::id(),
                'count' => $inventoryItems->count(),
                'items' => $inventoryItems->toArray()
            ]);
            return response()->json($inventoryItems);
        } catch (\Exception $e) {
            Log::error('Failed to fetch inventory items', [
                'error' => $e->getMessage(),
                'branch_id' => $branchId,
                'user_id' => Auth::id(),
                'stack' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    public function storeFromImport(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);
        $serviceType = ServiceType::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'branch_id' => Auth::user()->branch_id ?? null,
        ]);
        return redirect()->back()->with('success', 'Service type added successfully!');
    }
}