<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LaundryTransaction;
use App\Models\LoyaltyPointHistory;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Allow staff to access loyalty functions too
        $this->middleware('can:isAdmin')->except([
            'index',
            'show',
            'searchByPhone',
            'awardPoints',
            'redeemPoints',
            'printLoyaltyCard'
        ]);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $user = auth()->user();
        $query = Customer::query();

        // Branch restriction for non-admins
        if (!in_array($user->role, ['admin', 'admin_assistant'])) {
            $query->whereHas('transactions', function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })->withCount(['transactions' => function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            }]);
        } else {
            $query->withCount('transactions');
        }

        // Search filter
        $query->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('gmail', 'like', "%{$search}%");
        });

        // Date registered filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Loyalty points filter
        if ($request->filled('points')) {
            switch ($request->points) {
                case '0-10':
                    $query->whereBetween('loyalty_points', [0, 10]);
                    break;
                case '11-50':
                    $query->whereBetween('loyalty_points', [11, 50]);
                    break;
                case '51-100':
                    $query->whereBetween('loyalty_points', [51, 100]);
                    break;
                case '100+':
                    $query->where('loyalty_points', '>=', 100);
                    break;
            }
        }

        // Branch filter (only for admins)
        if ($request->filled('branch_id') && in_array($user->role, ['admin', 'admin_assistant'])) {
            $query->whereHas('transactions', function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        // Paginate with query string
        $customers = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->query());

        // Pass branches only for admin views
        $branches = in_array($user->role, ['admin', 'admin_assistant']) ? Branch::all() : null;

        return view('customers.index', compact('customers', 'search', 'branches'));
    }

    public function show(Customer $customer)
    {
        $user = auth()->user();

        $query = $customer->transactions()->with('branch', 'serviceType');

        if (!in_array($user->role, ['admin', 'admin_assistant'])) {
            $query->where('branch_id', $user->branch_id);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('customers.show', compact('customer', 'transactions'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'gmail' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'preferences.detergent_type' => 'nullable|in:hypoallergenic,regular,fragrance-free',
        ]);

        $customer->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'gmail' => $validated['gmail'],
            'address' => $validated['address'],
            'preferences' => ['detergent_type' => $request->input('preferences.detergent_type')],
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function awardPoints(Request $request, Customer $customer)
    {
        $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $customer->increment('loyalty_points', $request->points);

        LoyaltyPointHistory::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'points' => $request->points,
            'type' => 'award',
            'note' => 'Awarded by ' . Auth::user()->name,
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Points awarded successfully.');
    }

    public function redeemPoints(Request $request, Customer $customer)
    {
        $request->validate([
            'points' => 'required|integer|min:1|max:' . $customer->loyalty_points,
        ]);

        $customer->decrement('loyalty_points', $request->points);

        LoyaltyPointHistory::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'points' => $request->points,
            'type' => 'redeem',
            'note' => 'Redeemed by ' . Auth::user()->name,
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Points redeemed successfully.');
    }

    public function printLoyaltyCard(Customer $customer)
    {
        return view('customers.print-loyalty', compact('customer'));
    }

    public function searchByPhone(Request $request)
{
    $phone = $request->query('phone');
    $validator = Validator::make(['phone' => $phone], [
        'phone' => 'required|string|max:20',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()->first()], 422);
    }

    $customer = Customer::where('phone', $phone)->first();
    return response()->json(['customer' => $customer ?: null]);
}
}