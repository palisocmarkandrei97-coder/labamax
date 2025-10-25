<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\LaundryTransaction;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LaundryTransactionController extends Controller
{
    public function index()
    {
        $transactions = LaundryTransaction::all();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $services = ServiceType::all();
        return view('transactions.create', compact('services'));
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{10,15}$/'],
            'service_type_id' => ['required', 'exists:service_types,id'],
            'batches' => ['required', 'integer', 'min:1'],
        ]);

        // Normalize the customer name and phone
        $customerName = trim($validated['customer_name']);
        $customerPhone = trim($validated['customer_phone']);
        $batches = $validated['batches'];

        // Define inventory deduction rules (per batch)
        $deductionRules = [
            'Detergent' => 0.5, // 0.5 units per batch
            'Fabric Softener' => 0.2, // 0.2 units per batch
        ];

        // Get the branch ID of the authenticated user
        $branchId = auth()->user()->branch_id;

        // Check inventory availability
        DB::beginTransaction();
        try {
            foreach ($deductionRules as $itemName => $amountPerBatch) {
                $totalDeduction = $amountPerBatch * $batches;

                $inventory = InventoryItem::where('branch_id', $branchId)
                    ->where('name', $itemName)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory || $inventory->quantity < $totalDeduction) {
                    $unit = $inventory ? $inventory->unit : 'units';
                    $available = $inventory ? $inventory->quantity : 0;
                    throw new \Exception("Insufficient inventory for {$itemName}. Required: {$totalDeduction} {$unit}, Available: {$available} {$unit}");
                }
            }

            // Look up the customer (case-insensitive)
            $customer = Customer::whereRaw('LOWER(name) = ?', [strtolower($customerName)])
                ->first();

            if ($customer) {
                $customer->update(['phone' => $customerPhone]);
            } else {
                $customer = Customer::create([
                    'name' => $customerName,
                    'phone' => $customerPhone,
                ]);
            }

            // Create the transaction
            $transaction = LaundryTransaction::create([
                'customer_id' => $customer->id,
                'customer_name' => $customerName,
                'service_type_id' => $validated['service_type_id'],
                'batches' => $batches,
                'user_id' => auth()->id(),
                'branch_id' => $branchId,
            ]);

            // Deduct inventory
            foreach ($deductionRules as $itemName => $amountPerBatch) {
                $totalDeduction = $amountPerBatch * $batches;

                $inventory = InventoryItem::where('branch_id', $branchId)
                    ->where('name', $itemName)
                    ->first();

                if (!$inventory) {
                    throw new \Exception("Inventory item {$itemName} not found for branch ID {$branchId}.");
                }

                $originalQuantity = $inventory->quantity;
                $inventory->decrement('quantity', $totalDeduction);

                // Verify the decrement worked
                $inventory->refresh();
                if ($inventory->quantity !== $originalQuantity - $totalDeduction) {
                    throw new \Exception("Failed to deduct {$totalDeduction} {$inventory->unit} of {$itemName}.");
                }

                Log::info("Deducted {$totalDeduction} {$inventory->unit} of {$itemName} for transaction ID {$transaction->id} at branch ID {$branchId}. New quantity: {$inventory->quantity}");
            }

            DB::commit();

            return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to create transaction: {$e->getMessage()}");
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(LaundryTransaction $transaction)
    {
        if (auth()->user()->can('isAdmin') || $transaction->branch_id === auth()->user()->branch_id) {
            return view('transactions.show', compact('transaction'));
        }

        abort(403, 'Unauthorized action: You do not have access to this transaction.');
    }
}