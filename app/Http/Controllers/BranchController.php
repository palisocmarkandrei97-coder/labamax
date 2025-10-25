<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BranchController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:isAdmin');
    }

    public function index()
    {
        // Get branches sorted and grouped by location
        $branches = Branch::orderBy('location')
            ->orderBy('name')
            ->get()
            ->groupBy('location');

        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        Log::info('Attempting to create branch', [
            'user_id' => $user->id,
            'role' => $user->role,
            'isAdmin' => $user->can('isAdmin'),
            'form_data' => $request->all(),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        try {
            Branch::create([
                'name' => trim($validated['name']),
                'location' => trim($validated['location']),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create branch', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'form_data' => $request->all(),
            ]);
            return back()->withInput()->with('error', 'Failed to create branch: ' . $e->getMessage());
        }

        Log::info('Branch created successfully', [
            'user_id' => $user->id,
            'branch_name' => $validated['name'],
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $user = auth()->user();

        Log::info('Attempting to update branch', [
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'form_data' => $request->all(),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'discount_percent' => 'nullable|integer|min:0|max:100',
        ]);

        try {
            $branch->update([
                'name' => trim($validated['name']),
                'location' => trim($validated['location']),
                'discount_enabled' => $request->has('discount_enabled'),
                'promo_enabled' => $request->has('promo_enabled'),
                'discount_percent' => $request->has('discount_enabled') ? ($validated['discount_percent'] ?? 0) : 0,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update branch', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return back()->withInput()->with('error', 'Failed to update branch.');
        }

        return redirect()->route('branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $user = auth()->user();

        Log::info('Attempting to delete branch', [
            'user_id' => $user->id,
            'branch_id' => $branch->id,
        ]);

        try {
            $branch->delete();
        } catch (\Exception $e) {
            Log::error('Failed to delete branch', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Failed to delete branch.');
        }

        return redirect()->route('branches.index')->with('success', 'Branch deleted successfully.');
    }
}
