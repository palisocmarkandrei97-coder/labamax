<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryHistory;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $roleFilter = $request->query('role');
        $search = $request->query('search');

        $query = InventoryItem::with([
            'branch',
            'histories' => fn($query) => $query->latest()->with(['user', 'inventoryItem' => fn($q) => $q->withTrashed()])
        ]);

        if ($user->role !== 'admin') {
            $query->where('branch_id', $user->branch_id);
        }

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        $items = $query->get();

        $historyQuery = InventoryHistory::with(['user', 'inventoryItem' => fn($q) => $q->withTrashed()])
            ->latest();

        if ($user->role !== 'admin') {
            $historyQuery->whereHas('inventoryItem', fn($q) => $q->where('branch_id', $user->branch_id));
        }

        if ($roleFilter) {
            $historyQuery->whereHas('user', fn($q) => $q->where('role', $roleFilter));
        }

        $histories = $historyQuery->get();

    $branches = $user->role === 'admin' ? Branch::all() : Branch::where('id', $user->branch_id)->get();
    $roleFilter = $request->query('role');
    $dateFrom = $request->query('date_from');
    $dateTo = $request->query('date_to');
    $tab = $request->query('tab');
    $branchTab = $request->query('branch_tab');

    return view('inventory.index', compact('items', 'histories', 'search', 'branches', 'roleFilter', 'dateFrom', 'dateTo', 'tab', 'branchTab'));
    }

    public function store(Request $request)
{
    $user = Auth::user();

    if (!in_array($user->role, ['admin', 'admin_assistant'])) {
        Log::warning('Unauthorized attempt to add inventory item', ['user_id' => $user->id]);
        abort(403, 'Unauthorized action: Only admins and admin assistants can add inventory items.');
    }

    $allowedUnits = ['pcs','kg','g','L','ml','sachet','bottle'];
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            function ($attribute, $value, $fail) use ($request, $user) {
                $nameLower = strtolower(trim($value));

                // Determine branch(s) for validation
                if ($user->role === 'admin') {
                    $branch_id = $request->input('branch_id');
                    if ($branch_id === 'all') {
                        $branches = Branch::all();
                        foreach ($branches as $branch) {
                            $exists = InventoryItem::where('branch_id', $branch->id)
                                ->whereRaw('LOWER(name) = ?', [$nameLower])
                                ->exists();
                            if ($exists) {
                                $fail("An item with the name '$value' already exists for branch '{$branch->name}' (case-insensitive).");
                            }
                        }
                        return;
                    }
                } else {
                    $branch_id = $user->branch_id;
                }

                if (!empty($branch_id)) {
                    $exists = InventoryItem::where('branch_id', $branch_id)
                        ->whereRaw('LOWER(name) = ?', [$nameLower])
                        ->exists();
                    if ($exists) {
                        $fail('An item with this name already exists for the selected branch (case-insensitive).');
                    }
                }
            },
        ],
    'quantity' => 'required|integer|min:0',
        'price' => 'nullable|numeric|min:0',
    'unit' => ['required','string','max:255', function($attr,$value,$fail) use ($allowedUnits){ if (!in_array($value,$allowedUnits)) $fail('Invalid unit selected.'); }],
        'image' => 'nullable|image|mimes:jpeg,png,webp,bmp,tiff|max:2048',
        'branch_id' => 'nullable', // safe for admin
    ]);

    $name = strtoupper(trim($validated['name']));
    // Ensure quantity is a whole number
    $quantity = (int) $validated['quantity'];
    $price = isset($validated['price']) ? round($validated['price'], 2) : null;
    // Use selected unit
    $unit = $validated['unit'] ?? 'pcs';

    $imageUrl = $request->hasFile('image') ? $request->file('image')->store('inventory_images', 'public') : null;

    // Determine branches for creation
    if ($user->role === 'admin') {
        $branch_id = $validated['branch_id'] ?? null;
        if ($branch_id === 'all') {
            $branches = Branch::all();
            $createdItems = [];
            foreach ($branches as $branch) {
                $item = InventoryItem::create([
                    'branch_id' => $branch->id,
                    'name' => $name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'unit' => $unit,
                    'image_url' => $imageUrl,
                    'low_notified_at' => $quantity < 20 ? now() : null,
                ]);

                $createdItems[] = $item;

                InventoryHistory::create([
                    'inventory_item_id' => $item->id,
                    'user_id' => $user->id,
                    'action' => 'created',
                    'quantity_change' => $quantity,
                    'new_quantity' => $item->quantity,
                    'unit' => $unit,
                    'notes' => "Item created for branch {$branch->name}" . ($imageUrl ? ' with image' : ''),
                ]);

                Log::info('Inventory item added to branch', [
                    'user_id' => $user->id,
                    'name' => $name,
                    'branch_id' => $branch->id,
                    'price' => $price,
                    'image_url' => $item->image_url,
                ]);
            }

            if ($request->ajax() || $request->wantsJson()) {
                $itemsPayload = array_map(function($it){
                    return [
                        'id' => $it->id,
                        'name' => $it->name,
                        'quantity' => $it->quantity,
                        'quantity_formatted' => number_format($it->quantity, 0),
                        'unit' => $it->unit,
                        'price' => $it->price,
                        'price_formatted' => $it->price !== null ? '₱' . number_format($it->price, 2) : '',
                        'image_url' => $it->image_url ? asset('storage/' . $it->image_url) : null,
                    ];
                }, $createdItems);

                return response()->json([
                    'success' => true,
                    'message' => 'Inventory items added successfully to all branches.',
                    'items' => $itemsPayload,
                ]);
            }

            return redirect()->route('inventory.index')->with('success', 'Inventory items added successfully to all branches.');
        }
    } else {
        $branch_id = $user->branch_id;
    }

    // Single branch case
    $item = InventoryItem::create([
        'branch_id' => $branch_id,
        'name' => $name,
        'quantity' => $quantity,
        'price' => $price,
        'unit' => $unit,
        'image_url' => $imageUrl,
        // If creating an item that's already below threshold, mark as notified so dashboard doesn't treat it as a transition
        'low_notified_at' => $quantity < 20 ? now() : null,
    ]);

    InventoryHistory::create([
        'inventory_item_id' => $item->id,
        'user_id' => $user->id,
        'action' => 'created',
        'quantity_change' => $quantity,
        'new_quantity' => $item->quantity,
        'unit' => $unit,
        'notes' => 'Item created' . ($imageUrl ? ' with image' : ''),
    ]);

    Log::info('Inventory item added', [
        'user_id' => $user->id,
        'name' => $name,
        'branch_id' => $branch_id,
        'price' => $price,
        'image_url' => $item->image_url,
    ]);

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Inventory item added successfully.',
            'item' => [
                'id' => $item->id,
                'name' => $item->name,
                'quantity' => $item->quantity,
                'quantity_formatted' => number_format($item->quantity, 0),
                'unit' => $item->unit,
                'price' => $item->price,
                'price_formatted' => $item->price !== null ? '₱' . number_format($item->price, 2) : '',
                'image_url' => $item->image_url ? asset('storage/' . $item->image_url) : null,
            ],
        ]);
    }

    return redirect()->route('inventory.index')->with('success', 'Inventory item added successfully.');
}

    public function update(Request $request, InventoryItem $item)
    {
        $user = Auth::user();
        if ($user->role === 'staff' || ($user->role === 'admin_assistant' && $user->branch_id !== $item->branch_id)) {
            Log::warning('Unauthorized attempt to update inventory item', [
                'user_id' => $user->id,
                'item_id' => $item->id,
            ]);
            abort(403, 'Unauthorized action.');
        }

    $allowedUnits = ['pcs','kg','g','L','ml','sachet','bottle'];
    $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($item, $user) {
                    $nameLower = strtolower(trim($value));
                    $exists = InventoryItem::where('branch_id', $item->branch_id)
                        ->whereRaw('LOWER(name) = ?', [$nameLower])
                        ->where('id', '!=', $item->id)
                        ->exists();
                    if ($exists) {
                        $fail('An item with this name already exists for this branch (case-insensitive).');
                    }
                },
            ],
            // Enforce whole-number quantities and non-negative
            'quantity' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            // unit is accepted but will be overridden to 'pcs' for consistency
            'unit' => ['required','string','max:255', function($attr,$value,$fail) use ($allowedUnits){ if (!in_array($value,$allowedUnits)) $fail('Invalid unit selected.'); }],
            'image' => 'nullable|image|mimes:jpeg,png,webp,bmp,tiff|max:2048', // Updated to include common formats, excluding GIF
        ]);

        // Capture old values
        $oldValues = [
            'name' => $item->name,
            'quantity' => $item->quantity,
            'price' => $item->price,
            'unit' => $item->unit,
            'image_url' => $item->image_url,
        ];

    // Prepare new values
    // Ensure quantity is a whole number; use selected unit
    $quantity = (int) $validated['quantity'];
    $price = isset($validated['price']) ? round($validated['price'], 2) : null;
    $unit = $validated['unit'] ?? $item->unit;

        $newValues = [
            'name' => strtoupper(trim($validated['name'])),
            'quantity' => $quantity,
            'price' => $price,
            'unit' => $unit,
            'image_url' => $item->image_url,
        ];

        // If quantity is restored to >=20, clear low_notified_at so future drops will notify
        if ($quantity >= 20) {
            $newValues['low_notified_at'] = null;
            // Mark any existing low-inventory DB notifications referencing this item as read
            try {
                $like = '%"id":' . $item->id . '%';
                $updated = DB::table('notifications')
                    ->where('type', 'LowInventoryNotification')
                    ->whereNull('read_at')
                    ->where('data', 'like', $like)
                    ->update(['read_at' => now(), 'updated_at' => now()]);
                Log::info('Marked low inventory notifications as read on update', ['item_id' => $item->id, 'rows_updated' => $updated]);
            } catch (\Exception $e) {
                Log::error('Failed to mark low inventory notifications as read on update: ' . $e->getMessage(), ['item_id' => $item->id]);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($item->image_url) {
                Storage::disk('public')->delete($item->image_url);
            }
            $newValues['image_url'] = $request->file('image')->store('inventory_images', 'public');
        }

        // Build notes for changed fields
        $changes = [];
        if ($oldValues['name'] !== $newValues['name']) {
            $changes[] = "name from '{$oldValues['name']}' to '{$newValues['name']}'";
        }
        if ((int) $oldValues['quantity'] !== $newValues['quantity']) {
            $changes[] = "quantity from {$oldValues['quantity']} to {$newValues['quantity']}";
        }
        if ($oldValues['price'] !== $newValues['price']) {
            $changes[] = "price from " . ($oldValues['price'] !== null ? $oldValues['price'] : 'NULL') . " to " . ($newValues['price'] !== null ? $newValues['price'] : 'NULL');
        }
        if ($oldValues['unit'] !== $newValues['unit']) {
            $changes[] = "unit from '{$oldValues['unit']}' to '{$newValues['unit']}'";
        }
        if ($request->hasFile('image')) {
            $changes[] = "image updated";
        }

        // Only proceed if there are actual changes
        if (empty($changes)) {
            Log::info('No changes detected for inventory item update', [
                'user_id' => $user->id,
                'item_id' => $item->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
            ]);
            return redirect()->route('inventory.index')->with('success', 'No changes made to the inventory item.');
        }

        // Update item
        $item->update($newValues);

        // Immediate notification: if item crossed from >=20 to <20 and wasn't notified yet, notify now
        try {
            $wasAbove = (int)$oldValues['quantity'] >= 20;
            $isNowLow = $item->quantity < 20;
            if ($wasAbove && $isNowLow && !$item->low_notified_at) {
                // notify recipients for this branch
                $branchId = $item->branch_id;
                $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])
                    ->where(function($q) use ($branchId) {
                        $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                    })->get();

                if ($recipientUsers->isEmpty()) {
                    try { Log::warning('InventoryController.update: no branch-specific recipients found, falling back to all admins', ['branch_id'=>$branchId,'item_id'=>$item->id]); } catch (\Exception $__e) {}
                    $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])->get();
                }

                if ($recipientUsers->isEmpty()) {
                    try { Log::warning('InventoryController.update: final fallback to first user', ['branch_id'=>$branchId,'item_id'=>$item->id]); } catch (\Exception $__e) {}
                    $maybe = \App\Models\User::first();
                    if ($maybe) $recipientUsers = collect([$maybe]);
                }

                $emails = $recipientUsers->pluck('email')->filter()->unique();
                if ($emails->isNotEmpty()) {
                    try {
                        Mail::to($emails->toArray())->send(new \App\Mail\LowInventoryAlert(collect([$item])));
                    } catch (\Exception $e) {
                        Log::error('Immediate low inventory email failed: ' . $e->getMessage());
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
                        Log::info('Attempting to insert low inventory notification', ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                        try {
                            DB::table('notifications')->insert($payload);
                            Log::info('Inserted low inventory notification', ['recipient_id' => $recipientUser->id, 'notification_id' => $payload['id']]);
                        } catch (\Exception $e) {
                            Log::error('Failed to insert immediate low inventory notification: ' . $e->getMessage(), ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                            // As a fallback, write to a debug file so we can inspect persisted payloads
                            try {
                                file_put_contents(storage_path('logs/notification_fallback.log'), '[' . now() . '] ' . json_encode(['error' => $e->getMessage(), 'recipient_id' => $recipientUser->id, 'payload' => $payload]) . PHP_EOL, FILE_APPEND | LOCK_EX);
                            } catch (\Exception $__e) {
                                Log::error('Failed to write notification fallback file: ' . $__e->getMessage());
                            }
                        }
                    }

                // mark item as notified
                $item->low_notified_at = now();
                $item->save();
            }
        } catch (\Exception $e) {
            Log::error('Immediate low inventory notification failed: ' . $e->getMessage());
        }

        // Create a single history record
        $notes = 'Changed ' . implode(', ', $changes);
        InventoryHistory::create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
            'action' => 'updated',
            'quantity_change' => $newValues['quantity'] - (int) $oldValues['quantity'],
            'new_quantity' => $item->quantity,
            'unit' => $item->unit,
            'notes' => $notes,
        ]);

        Log::info('Inventory item updated', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'name' => $item->name,
            'changes' => $changes,
            'image_url' => $item->image_url,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $item->refresh();
            return response()->json([
                'success' => true,
                'item' => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'quantity' => $item->quantity,
                    'quantity_formatted' => number_format($item->quantity, 0),
                    'unit' => $item->unit,
                    'price' => $item->price,
                    'price_formatted' => $item->price !== null ? '₱' . number_format($item->price, 2) : '',
                    'branch_id' => $item->branch_id,
                    'image_url' => $item->image_url ? asset('storage/' . $item->image_url) : null,
                ]
            ]);
        }

        // If the form requested to return to low inventory page, stay there
        if ($request->input('return_to') === 'low') {
            return redirect()->route('inventory.low')->with('success', 'Item updated successfully!');
        }

        return redirect()->route('inventory.index', [
            'branch_tab' => $request->branch_tab,
            'tab' => $request->tab,
            'search' => $request->search,
        ])->with('success', 'Item updated successfully!');
    }

    public function destroy(Request $request, InventoryItem $item)
    {
        $user = Auth::user();

        Log::debug('Attempting to delete inventory item', [
            'user_id' => $user->id,
            'item_id' => $item->id ?? 'null',
            'item_exists' => !empty($item),
            'item_trashed' => !empty($item) && $item->trashed(),
            'item_data' => $item ? $item->toArray() : 'null',
            'request_url' => request()->fullUrl(),
            'route_parameters' => request()->route()->parameters(),
            'input_data' => request()->all(),
        ]);

        if ($user->role === 'staff' || ($user->role === 'admin_assistant' && $user->branch_id !== ($item->branch_id ?? null))) {
            Log::warning('Unauthorized attempt to delete inventory item', [
                'user_id' => $user->id,
                'item_id' => $item->id ?? 'null',
            ]);
            abort(403, 'Unauthorized action.');
        }

        if (!$item || !$item->id || $item->trashed()) {
            Log::warning('Attempt to delete invalid or already deleted item', [
                'user_id' => $user->id,
                'item_id' => $item->id ?? 'null',
                'item_exists' => !empty($item),
                'item_trashed' => !empty($item) && $item->trashed(),
                'item_data' => $item ? $item->toArray() : 'null',
            ]);
            return redirect()->route('inventory.index')->with('error', 'Item not found or already deleted.');
        }

        // Delete image if it exists
        if ($item->image_url) {
            Storage::disk('public')->delete($item->image_url);
        }

        $item->delete();

        InventoryHistory::create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
            'action' => 'deleted',
            'quantity_change' => 0,
            'new_quantity' => 0,
            'unit' => $item->unit,
            'notes' => 'Item deleted',
        ]);

        Log::info('Inventory item deleted', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'name' => $item->name,
        ]);

        return redirect()->route('inventory.index', [
            'branch_tab' => $request->branch_tab,
            'tab' => $request->tab,
            'search' => $request->search,
        ])->with('success', 'Item deleted successfully!');
    }

    public function decrement(Request $request, InventoryItem $item)
    {
        $user = Auth::user();
        if ($user->role === 'staff' || ($user->role === 'admin_assistant' && $user->branch_id !== $item->branch_id)) {
            Log::warning('Unauthorized attempt to decrement inventory item', [
                'user_id' => $user->id,
                'item_id' => $item->id,
            ]);
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($item->quantity < $validated['amount']) {
            return redirect()->back()->with('error', 'Not enough inventory.');
        }

        $item->quantity = round($item->quantity - $validated['amount'], 2);
        $item->save();

        // If quantity recovered to >=20, clear low_notified_at so future drops will trigger notifications
        if ($item->quantity >= 20) {
            $item->low_notified_at = null;
            $item->save();
            // Mark DB notifications as read for this item
            try {
                $like = '%"id":' . $item->id . '%';
                $updated = DB::table('notifications')
                    ->where('type', 'LowInventoryNotification')
                    ->whereNull('read_at')
                    ->where('data', 'like', $like)
                    ->update(['read_at' => now(), 'updated_at' => now()]);
                Log::info('Marked low inventory notifications as read on decrement', ['item_id' => $item->id, 'rows_updated' => $updated]);
            } catch (\Exception $e) {
                Log::error('Failed to mark low inventory notifications as read on decrement: ' . $e->getMessage(), ['item_id' => $item->id]);
            }
        }

        // Immediate notification: if item crossed from >=20 to <20 and wasn't notified yet, notify now
        try {
            $wasAbove = $item->quantity + $validated['amount'] >= 20; // previous quantity before decrement
            $isNowLow = $item->quantity < 20;
            if ($wasAbove && $isNowLow && !$item->low_notified_at) {
                $branchId = $item->branch_id;
                $cacheKey = 'low_inventory_alert_sent_' . $branchId . '_' . now()->format('Y_m_d');
                if (!Cache::has($cacheKey)) {
                    $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])
                        ->where(function($q) use ($branchId) {
                            $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                        })->get();

                    if ($recipientUsers->isEmpty()) {
                        try { Log::warning('InventoryController.decrement: no branch-specific recipients found, falling back to all admins', ['branch_id'=>$branchId,'item_id'=>$item->id]); } catch (\Exception $__e) {}
                        $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])->get();
                    }

                    if ($recipientUsers->isEmpty()) {
                        try { Log::warning('InventoryController.decrement: final fallback to first user', ['branch_id'=>$branchId,'item_id'=>$item->id]); } catch (\Exception $__e) {}
                        $maybe = \App\Models\User::first();
                        if ($maybe) $recipientUsers = collect([$maybe]);
                    }

                    $emails = $recipientUsers->pluck('email')->filter()->unique();
                    if ($emails->isNotEmpty()) {
                        Mail::to($emails->toArray())->send(new \App\Mail\LowInventoryAlert(collect([$item])));
                    }

                    foreach ($recipientUsers as $recipientUser) {
                        try {
                            DB::table('notifications')->insert([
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
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to insert immediate low inventory notification: ' . $e->getMessage());
                        }
                    }

                    Cache::put($cacheKey, true, now()->addDay());
                    $item->low_notified_at = now();
                    $item->save();
                }
            }
        } catch (\Exception $e) {
            Log::error('Immediate low inventory notification failed (decrement): ' . $e->getMessage());
        }

        InventoryHistory::create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
            'action' => 'decremented',
            'quantity_change' => -$validated['amount'],
            'new_quantity' => $item->quantity,
            'unit' => $item->unit,
            'notes' => "Decremented {$validated['amount']} from inventory",
        ]);

        return redirect()->route('inventory.index')->with('success', 'Inventory item decremented successfully.');
    }

    public function lowInventory()
    {
        $user = Auth::user();
        $query = InventoryItem::with(['branch', 'histories.user'])->where('quantity', '<', 20);

        if ($user->role !== 'admin') {
            $query->where('branch_id', $user->branch_id);
        }

        $items = $query->get();

        return view('inventory.low', compact('items'));
    }
}
