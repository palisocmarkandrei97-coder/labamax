@extends('layouts.app')

@section('title', 'Registered Staff')

@section('content')
<style>
    .staff-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
    }

    .staff-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .staff-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .staff-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 8px 0;
        position: relative;
        z-index: 1;
    }

    .staff-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0 0 24px 0;
        position: relative;
        z-index: 1;
    }

    .header-actions {
        display: flex;
        gap: 16px;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .search-input {
        flex: 1;
        max-width: 400px;
        padding: 12px 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: white;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .search-input:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.2);
    }

    .filter-select {
        padding: 12px 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: white;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        min-width: 150px;
    }

    .filter-select option {
        background: #667eea;
        color: white;
    }

    .filter-select:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.2);
    }

    .register-btn {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .register-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        color: white;
        text-decoration: none;
    }

    .alert-message {
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border-left: 4px solid #047857;
    }

    .alert-error {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border-left: 4px solid #b91c1c;
    }

    .branch-section {
        background: white;
        border-radius: 16px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .branch-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .branch-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .branch-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .branch-details h3 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
    }

    .branch-stats {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .staff-count {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pin-btn {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pin-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .staff-table {
        width: 100%;
        border-collapse: collapse;
    }

    .staff-table th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 16px 12px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .staff-table th i {
        margin-right: 8px;
        color: #667eea;
    }

    .staff-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .staff-table tbody tr {
        transition: all 0.3s ease;
    }

    .staff-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .staff-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .staff-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .staff-details h4 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
    }

    .staff-email {
        font-size: 0.9rem;
        color: #6b7280;
        margin-top: 2px;
    }

    .role-badge {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .role-badge.admin_assistant {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .date-registered {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        color: white;
        text-decoration: none;
    }

    .no-staff {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
        margin: 32px 0;
    }

    .no-staff i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 20px;
    }

    .no-staff h3 {
        color: #374151;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .no-staff p {
        margin: 0 0 20px 0;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 24px;
        border-radius: 20px 20px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h5 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .modal-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.error {
        border-color: #ef4444;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 80px 1fr;
        gap: 16px;
    }

    .help-text {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 4px;
    }

    .modal-footer {
        padding: 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        padding: 12px 24px;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }

    .btn-save:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 768px) {
        .staff-container {
            padding: 16px;
        }

        .staff-header {
            padding: 24px;
        }

        .staff-header h1 {
            font-size: 2rem;
        }

        .header-actions {
            flex-direction: column;
            gap: 12px;
        }

        .search-input {
            max-width: none;
        }

        .branch-header {
            flex-direction: column;
            gap: 16px;
            align-items: flex-start;
        }

        .branch-stats {
            align-self: stretch;
            justify-content: space-between;
        }

        .staff-table {
            overflow-x: auto;
        }

        .staff-table table {
            min-width: 600px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            margin: 20px;
        }

        .modal-footer {
            flex-direction: column;
        }
    }
</style>

<div class="staff-container">
    <div class="staff-header">
        <h1><i class="bi bi-people"></i> Staff Management</h1>
        <p>Manage staff members across all branches</p>
        
        <div class="header-actions">
            <input id="searchStaff" type="text" class="search-input" placeholder="Search staff by name or email...">
            <select id="filterBranch" class="filter-select">
                <option value="all">All branches</option>
                @foreach($branches as $b)
                    <option value="{{ $b->name }}">{{ $b->name }}</option>
                @endforeach
            </select>
            @if(in_array(auth()->user()->role, ['admin','admin_assistant']))
                <button onclick="openRegisterModal()" class="register-btn">
                    <i class="bi bi-person-plus"></i> Register Staff
                </button>
            @endif
        </div>
    </div>

    @if($staffUsers->count())
        @php
            $groupedStaff = $staffUsers->groupBy('branch.name');
        @endphp

        @foreach($groupedStaff as $branchName => $staffGroup)
            <div class="branch-section" data-branch="{{ $branchName }}">
                <div class="branch-header">
                    <div class="branch-info">
                        <div class="branch-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="branch-details">
                            <h3>{{ $branchName ?? 'Unassigned' }}</h3>
                        </div>
                    </div>
                    <div class="branch-stats">
                        <div class="staff-count">
                            <i class="bi bi-people"></i>
                            {{ $staffGroup->count() }} staff
                        </div>
                        <button class="pin-btn" title="Pin branch" aria-pressed="false">
                            <i class="bi bi-pin"></i> Pin
                        </button>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table class="staff-table">
                        <thead>
                            <tr>
                                <th><i class="bi bi-person"></i> Name</th>
                                <th><i class="bi bi-envelope"></i> Email</th>
                                <th><i class="bi bi-person-badge"></i> Role</th>
                                <th><i class="bi bi-calendar"></i> Date Registered</th>
                                <th><i class="bi bi-gear"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($staffGroup as $staff)
                                <tr data-staff-name="{{ strtolower($staff->name) }}" data-staff-email="{{ strtolower($staff->email) }}">
                                    <td>
                                        <div class="staff-info">
                                            <div class="staff-avatar">
                                                {{ strtoupper(substr($staff->name,0,1)) }}
                                            </div>
                                            <div class="staff-details">
                                                <h4>{{ $staff->name }}</h4>
                                                <div class="staff-email">{{ $staff->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $staff->email }}</td>
                                    <td>
                                        <span class="role-badge {{ $staff->role }}">
                                            {{ ucfirst(str_replace('_', ' ', $staff->role)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="date-registered">{{ $staff->created_at->format('M d, Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button onclick="openEditModal({{ $staff->id }})" class="btn-edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.register_staff.destroy', $staff->id) }}" method="POST" style="display: inline;" class="confirm-delete-form">
                                            @csrf
                                            @method('DELETE')
                                                <button type="submit" class="btn-delete">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="no-staff">
            <i class="bi bi-people"></i>
            <h3>No Staff Members Registered</h3>
            <p>No staff members have been registered yet.</p>
            <p>Use the Register Staff button to add new staff members to your branches.</p>
                @if(in_array(auth()->user()->role, ['admin','admin_assistant']))
                <button onclick="openRegisterModal()" class="register-btn">
                    <i class="bi bi-person-plus"></i> Register Staff
                </button>
                @endif
        </div>
    @endif
</div>


<!-- Register Modal -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5><i class="bi bi-person-plus"></i> Register New Staff</h5>
            <button type="button" class="modal-close" onclick="closeRegisterModal()">
                <i class="bi bi-x"></i>
            </button>
            </div>
        
        <form action="{{ route('admin.register_staff.store') }}" method="POST" id="registerForm">
                @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> First Name</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required placeholder="Enter first name">
                        @error('first_name')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                                </div>
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> Middle Initial</label>
                        <input type="text" name="middle_initial" class="form-control" value="{{ old('middle_initial') }}" maxlength="1" placeholder="M">
                        @error('middle_initial')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                        @enderror
                                </div>
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> Surname</label>
                        <input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required placeholder="Enter surname">
                        @error('surname')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                        @enderror
                            </div>
                        </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Enter email address">
                    @error('email')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="bi bi-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                    <div class="help-text">Minimum 8 characters.</div>
                    @error('password')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                        </div>

                <div class="form-group">
                    <label><i class="bi bi-lock-fill"></i> Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Confirm password">
                    @error('password_confirmation')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                        </div>

                <div class="form-group">
                    <label><i class="bi bi-building"></i> Assign Branch</label>
                    <select name="branch_id" class="form-control" required>
                                <option value="" disabled selected>Select Branch</option>
                                @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                    @error('branch_id')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                        </div>

                <div class="form-group">
                    <label><i class="bi bi-person-badge"></i> Role</label>
                    <select name="role" class="form-control" required>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="admin_assistant" {{ old('role') == 'admin_assistant' ? 'selected' : '' }}>Admin Assistant</option>
                            </select>
                    @error('role')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    </div>
                </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeRegisterModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" class="btn-save" id="registerBtn">
                    <i class="bi bi-check-circle"></i> Register Staff
                </button>
                </div>
            </form>
    </div>
</div>

<!-- Edit Modals -->
@foreach($staffUsers as $staff)
<div id="editStaffModal{{ $staff->id }}" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5><i class="bi bi-pencil"></i> Edit: {{ $staff->name }}</h5>
            <button type="button" class="modal-close" onclick="closeEditModal({{ $staff->id }})">
                <i class="bi bi-x"></i>
            </button>
            </div>
        
        <form action="{{ route('admin.register_staff.update', $staff->id) }}" method="POST" id="editForm{{ $staff->id }}">
                @csrf
                @method('PUT')
            <div class="modal-body">
                    @php
                        $parts = preg_split('/\s+/', trim($staff->name));
                        $first = $parts[0] ?? '';
                        $last = count($parts) > 1 ? $parts[count($parts)-1] : '';
                        $middle_initial = '';
                        if (count($parts) > 2) {
                            $middle_initial = strtoupper(substr($parts[1], 0, 1));
                        }
                    @endphp
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> First Name</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $first) }}" required placeholder="Enter first name">
                        @error('first_name')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> Middle Initial</label>
                        <input type="text" name="middle_initial" class="form-control" value="{{ old('middle_initial', $middle_initial) }}" maxlength="1" placeholder="M">
                        @error('middle_initial')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-person"></i> Surname</label>
                        <input type="text" name="surname" class="form-control" value="{{ old('surname', $last) }}" required placeholder="Enter surname">
                        @error('surname')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $staff->email }}" required placeholder="Enter email address">
                    @error('email')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                    </div>

                <div class="form-group">
                    <label><i class="bi bi-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter new password">
                    <div class="help-text">Leave blank to keep current password. Minimum 8 characters.</div>
                    @error('password')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    </div>

                <div class="form-group">
                    <label><i class="bi bi-lock-fill"></i> Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                    @error('password_confirmation')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                    </div>

                <div class="form-group">
                    <label><i class="bi bi-building"></i> Branch</label>
                    <select name="branch_id" class="form-control" required>
                            <option value="" disabled>Select Branch</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $staff->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    @error('branch_id')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    </div>

                <div class="form-group">
                    <label><i class="bi bi-person-badge"></i> Role</label>
                    <select name="role" class="form-control" required>
                            <option value="staff" {{ $staff->role == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin_assistant" {{ $staff->role == 'admin_assistant' ? 'selected' : '' }}>Admin Assistant</option>
                        </select>
                    @error('role')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                    </div>
                </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal({{ $staff->id }})">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" class="btn-save" id="editBtn{{ $staff->id }}">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
                </div>
            </form>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchStaff');
    const filterSelect = document.getElementById('filterBranch');
    
    function filterStaff() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const selectedBranch = filterSelect.value;
        
        document.querySelectorAll('.branch-section').forEach(section => {
            const branchName = section.dataset.branch || '';
            const shouldShowBranch = selectedBranch === 'all' || branchName === selectedBranch;
            
            if (!shouldShowBranch) {
                section.style.display = 'none';
                return;
            }
            
            let hasVisibleStaff = false;
            section.querySelectorAll('tbody tr').forEach(row => {
                const staffName = row.dataset.staffName || '';
                const staffEmail = row.dataset.staffEmail || '';
                const shouldShowStaff = !searchTerm || 
                    staffName.includes(searchTerm) || 
                    staffEmail.includes(searchTerm);
                
                row.style.display = shouldShowStaff ? '' : 'none';
                if (shouldShowStaff) hasVisibleStaff = true;
            });
            
            section.style.display = hasVisibleStaff ? 'block' : 'none';
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', filterStaff);
    }
    
    if (filterSelect) {
        filterSelect.addEventListener('change', filterStaff);
    }

    // Modal functionality
    const registerModal = document.getElementById('registerModal');
    
    function openRegisterModal() {
        if (registerModal) {
            registerModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const firstInput = registerModal.querySelector('input[name="first_name"]');
                if (firstInput) firstInput.focus();
            }, 100);
        }
    }

    function closeRegisterModal() {
        if (registerModal) {
            registerModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    function openEditModal(staffId) {
        const editModal = document.getElementById('editStaffModal' + staffId);
        if (editModal) {
            editModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const firstInput = editModal.querySelector('input[name="first_name"]');
                if (firstInput) firstInput.focus();
            }, 100);
        }
    }

    function closeEditModal(staffId) {
        const editModal = document.getElementById('editStaffModal' + staffId);
        if (editModal) {
            editModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
            document.body.style.overflow = '';
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal[style*="flex"]');
            if (openModal) {
                openModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }
    });

    // Form submission loading states
    const registerForm = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');

    if (registerForm && registerBtn) {
        registerForm.addEventListener('submit', function() {
            registerBtn.disabled = true;
            registerBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Registering...';
        });
    }

    // Edit form submission loading states
    document.querySelectorAll('[id^="editForm"]').forEach(form => {
        const staffId = form.id.replace('editForm', '');
        const submitBtn = document.getElementById('editBtn' + staffId);
        
        if (submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
            });
        }
    });

    // Delete confirmation is handled globally by the layout (forms with class `confirm-delete-form`).

    // Pin branch functionality
    document.querySelectorAll('.pin-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const isPinned = this.getAttribute('aria-pressed') === 'true';
            this.setAttribute('aria-pressed', !isPinned);
            
            if (isPinned) {
                this.innerHTML = '<i class="bi bi-pin"></i> Pin';
                this.style.background = 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)';
            } else {
                this.innerHTML = '<i class="bi bi-pin-fill"></i> Pinned';
                this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            }
        });
    });

    // Make functions globally available
    window.openRegisterModal = openRegisterModal;
    window.closeRegisterModal = closeRegisterModal;
    window.openEditModal = openEditModal;
    window.closeEditModal = closeEditModal;

    // Auto-remove success alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-message');
        alerts.forEach(alert => {
            if (alert.classList.contains('alert-success')) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }, 4000);
});
</script>
@endsection
