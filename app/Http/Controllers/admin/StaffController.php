<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        Log::info('Accessing staff registration page', [
            'user_id' => $user->id,
            'role' => $user->role,
            'branch_id' => $user->branch_id,
        ]);

        // Restrict branches for admin_assistant
        $branches = $user->role === 'admin_assistant' 
            ? Branch::where('id', $user->branch_id)->get() 
            : Branch::all();
        $staffUsers = User::whereIn('role', ['staff', 'admin_assistant'])
            ->with('branch')
            ->when($user->role === 'admin_assistant', function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->get();

        return view('admin.register_staff', compact('branches', 'staffUsers'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        Log::info('Attempting to register staff', [
            'user_id' => $user->id,
            'role' => $user->role,
            'form_data' => $request->all(),
        ]);

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_initial' => 'nullable|string|size:1',
            'surname' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'branch_id' => [
                'required',
                'exists:branches,id',
                // Custom validation: admin_assistant can only register staff in their own branch
                function ($attribute, $value, $fail) use ($user) {
                    if ($user->role === 'admin_assistant' && $value != $user->branch_id) {
                        $fail('Admin assistants can only register staff for their assigned branch.');
                    }
                },
            ],
            'role' => 'required|in:staff,admin_assistant',
        ]);

        // Combine into single name column: First M Last
        $name = $validated['first_name'];
        if (!empty($validated['middle_initial'])) {
            $name .= ' ' . strtoupper($validated['middle_initial']) . '.';
        }
        $name .= ' ' . $validated['surname'];

        Log::info('Validated data', ['data' => $validated]);

        try {
            $newUser = User::create([
                'name' => $name,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'branch_id' => $validated['branch_id'],
            ]);

            Log::info('Staff registered successfully', [
                'user_id' => $user->id,
                'new_user_id' => $newUser->id,
                'email' => $validated['email'],
                'role' => $validated['role'],
                'branch_id' => $validated['branch_id'],
            ]);

            return redirect()
                ->route('admin.register_staff.create')
                ->with('success', 'Staff registered successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to register staff', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Failed to register staff: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function edit(User $staff)
    {
        $user = Auth::user();
        Log::info('Accessing edit staff page', [
            'user_id' => $user->id,
            'staff_id' => $staff->id,
            'role' => $user->role,
        ]);

        if ($user->role === 'admin_assistant' && $staff->branch_id != $user->branch_id) {
            Log::warning('Admin assistant attempted to edit staff from unauthorized branch', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: You can only edit staff in your branch.');
        }

        if (!in_array($staff->role, ['staff', 'admin_assistant'])) {
            Log::warning('Attempt to edit non-staff user', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
                'staff_role' => $staff->role,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: Only staff or admin assistant users can be edited.');
        }

        $branches = $user->role === 'admin_assistant' 
            ? Branch::where('id', $user->branch_id)->get() 
            : Branch::all();
        $staffUsers = User::whereIn('role', ['staff', 'admin_assistant'])
            ->with('branch')
            ->when($user->role === 'admin_assistant', function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->get();

        return view('admin.register_staff', compact('staff', 'branches', 'staffUsers'));
    }

    public function update(Request $request, User $staff)
    {
        $user = Auth::user();
        Log::info('Attempting to update staff', [
            'user_id' => $user->id,
            'staff_id' => $staff->id,
            'role' => $user->role,
            'form_data' => $request->except(['password', 'password_confirmation']),
        ]);

        if ($user->role === 'admin_assistant' && $staff->branch_id != $user->branch_id) {
            Log::warning('Admin assistant attempted to update staff from unauthorized branch', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: You can only update staff in your branch.');
        }

        if (!in_array($staff->role, ['staff', 'admin_assistant'])) {
            Log::warning('Attempt to update non-staff user', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
                'staff_role' => $staff->role,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: Only staff or admin assistant users can be updated.');
        }


        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_initial' => 'nullable|string|size:1',
            'surname' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $staff->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'branch_id' => [
                'required',
                'exists:branches,id',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user->role === 'admin_assistant' && $value != $user->branch_id) {
                        $fail('Admin assistants can only update staff for their assigned branch.');
                    }
                },
            ],
            'role' => 'required|in:staff,admin_assistant',
        ]);

        // Combine into single name
        $name = $validated['first_name'];
        if (!empty($validated['middle_initial'])) {
            $name .= ' ' . strtoupper($validated['middle_initial']) . '.';
        }
        $name .= ' ' . $validated['surname'];

        try {
            $staff->update([
                'name' => $name,
                'email' => $validated['email'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $staff->password,
                'branch_id' => $validated['branch_id'],
                'role' => $validated['role'],
            ]);

            Log::info('Staff updated successfully', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
                'role' => $staff->role,
                'branch_id' => $staff->branch_id,
            ]);

            return redirect()->route('admin.register_staff.create')->with('success', 'Staff updated successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to update staff', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to update staff. Please try again.')->withInput();
        }
    }

    public function destroy(User $staff)
    {
        $user = Auth::user();
        Log::info('Attempting to delete staff', [
            'user_id' => $user->id,
            'staff_id' => $staff->id,
            'role' => $user->role,
        ]);

        if ($user->role === 'admin_assistant' && $staff->branch_id != $user->branch_id) {
            Log::warning('Admin assistant attempted to delete staff from unauthorized branch', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: You can only delete staff in your branch.');
        }

        if (!in_array($staff->role, ['staff', 'admin_assistant'])) {
            Log::warning('Attempt to delete non-staff user', [
                'user_id' => $user->id,
                'staff_id' => $staff->id,
                'staff_role' => $staff->role,
            ]);
            return redirect()->route('admin.register_staff.create')->with('error', 'Unauthorized: Only staff or admin assistant users can be deleted.');
        }

        $staff->delete();
        Log::info('Staff deleted successfully', ['user_id' => $user->id, 'staff_id' => $staff->id]);
        return redirect()->route('admin.register_staff.create')->with('success', 'Staff deleted successfully!');
    }
}