@extends('layouts.app')

@section('title', 'Branch Management')

@section('content')
<style>
/* Professional Branch Management Styles */
.container-fluid {
    padding: 2rem;
    max-width: 100%;
    background: #f8f9fa;
    min-height: 100vh;
}

/* Header Styles */
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.page-subtitle {
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.search-container {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 1rem;
    color: #6c757d;
    z-index: 2;
}

.search-input {
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: none;
    border-radius: 25px;
    background: rgba(255,255,255,0.9);
    width: 300px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    background: white;
    box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
}

/* Statistics Cards */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-card:nth-child(1) .stat-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-card:nth-child(2) .stat-icon {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
}

.stat-label {
    color: #6c757d;
    font-size: 1rem;
    font-weight: 500;
}

/* Alert Styles */
.alert {
    border-radius: 10px;
    border: none;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
}

/* Table Styles */
.table-container {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.table-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
}

.table-header h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.table {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background: #f8f9fa;
    border: none;
    padding: 1rem 1.5rem;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

.table tbody td {
    border: none;
    padding: 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f4;
}

.location-header {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
}

.location-title {
    font-weight: 600;
    color: #1976d2;
    font-size: 1.1rem;
    padding: 1rem 1.5rem !important;
}

.branch-row:hover {
    background: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.3s ease;
}

.branch-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.branch-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.2rem;
}

.branch-name {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
}

.branch-location {
    color: #6c757d;
    font-size: 0.9rem;
}

.location-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
}

.feature-badges {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.badge-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
}

.badge-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
}

.badge-secondary {
    background: linear-gradient(135deg, #e2e3e5 0%, #d6d8db 100%);
    color: #383d41;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.btn {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    border: none;
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-outline-primary {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.btn-outline-danger {
    background: transparent;
    color: #dc3545;
    border: 2px solid #dc3545;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.8rem;
}

/* Inventory-style edit/delete buttons (copied from inventory view) */
.btn-edit {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-edit:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-delete {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
}

.empty-state i {
    color: #6c757d;
    margin-bottom: 1rem;
}

.empty-state h5 {
    color: #495057;
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin-bottom: 1.5rem;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    backdrop-filter: blur(5px);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 0;
    border-radius: 15px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.close {
    color: white;
    font-size: 2rem;
    font-weight: bold;
    cursor: pointer;
    transition: opacity 0.3s ease;
}

.close:hover {
    opacity: 0.7;
}

.modal-form {
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #495057;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-section {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 2px solid #e9ecef;
}

.section-title {
    color: #495057;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-weight: 500;
    color: #495057;
}

input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #667eea;
}

.modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 2px solid #e9ecef;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container-fluid {
        padding: 1rem;
    }
    
    .header-content {
        flex-direction: column;
        align-items: stretch;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .search-input {
        width: 100%;
    }
    
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .modal-content {
        width: 95%;
        margin: 10% auto;
    }
    
    .modal-actions {
        flex-direction: column;
    }
}
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-title">
                <h1 class="page-title">
                    <i class="fas fa-building"></i>
                    Branch Management
                </h1>
                <p class="page-subtitle">Manage your laundry service branches</p>
            </div>
            <div class="header-actions">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input id="searchBranch" type="text" class="search-input" placeholder="Search branches or location...">
                </div>
                <button id="openAddModal" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Branch
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-building-fill"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $branches->flatten()->count() }}</div>
                <div class="stat-label">Total Branches</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-map-fill"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $branches->flatten()->pluck('location')->unique()->count() }}</div>
                <div class="stat-label">Locations</div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @foreach (['success', 'error'] as $msg)
        @if (session($msg))
            <div class="alert alert-{{ $msg === 'success' ? 'success' : 'danger' }} alert-dismissible fade show" role="alert">
                <i class="fas fa-{{ $msg === 'success' ? 'check-circle' : 'exclamation-triangle' }}"></i>
                {{ session($msg) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    <!-- Branches Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Branch Directory</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Branch Information</th>
                        <th>Location</th>
                        <th>Features</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $location => $locationBranches)
                        <tr class="location-header">
                            <td colspan="4" class="location-title">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $location }}
                            </td>
                        </tr>
                        @foreach($locationBranches as $branch)
                            <tr class="branch-row" data-discount-enabled="{{ $branch->discount_enabled ? 1 : 0 }}" data-promo-enabled="{{ $branch->promo_enabled ? 1 : 0 }}" data-name="{{ $branch->name }}" data-location="{{ $branch->location }}">
                                <td>
                                    <div class="branch-info">
                                        <div class="branch-avatar">
                                            {{ strtoupper(substr($branch->name,0,1)) }}
                                        </div>
                                        <div class="branch-details">
                                            <div class="branch-name">{{ $branch->name }}</div>
                                            <div class="branch-location">{{ $branch->location }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="location-badge">{{ $branch->location }}</span>
                                </td>
                                <td>
                                    <div class="feature-badges">
                                        @if($branch->discount_enabled)
                                            <span class="badge badge-success">
                                                <i class="fas fa-percentage"></i>
                                                Discount
                                            </span>
                                        @endif
                                        @if($branch->promo_enabled)
                                            <span class="badge badge-info">
                                                <i class="fas fa-tag"></i>
                                                Promo
                                            </span>
                                        @endif
                                        @if(!$branch->discount_enabled && !$branch->promo_enabled)
                                            <span class="badge badge-secondary">Standard</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit btn-sm" onclick="openEditModal({{ $branch->id }}, '{{ addslashes($branch->name) }}', '{{ addslashes($branch->location) }}')">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </button>
                                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline confirm-delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete btn-sm" title="Delete Branch">
                                                <i class="fas fa-trash"></i>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                    <h5>No branches available</h5>
                                    <p class="text-muted">Get started by adding your first branch</p>
                                    <button id="openAddModalEmpty" class="btn btn-primary">
                                        <i class="fas fa-plus"></i>
                                        Add First Branch
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Branch Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">
                <i class="fas fa-plus-circle"></i>
                Add New Branch
            </h2>
            <span class="close">&times;</span>
        </div>
        @php
            $locations = ['Bacoor Cavite','General Trias Cavite','Las Piñas','Santa Rosa Laguna','Tanza Cavite'];
            $oldLocation = old('location'); $oldNewLocation = old('new_location');
        @endphp
        <form action="{{ route('branches.store') }}" method="POST" class="modal-form">
            @csrf
            <div class="form-group">
                <label for="branch-name" class="form-label">
                    <i class="fas fa-building"></i>
                    Branch Name
                </label>
                <input type="text" id="branch-name" name="name" class="form-control" placeholder="Enter branch name" value="{{ old('name') }}" required>
            </div>
            
            <div class="form-group">
                <label for="add-location" class="form-label">
                    <i class="fas fa-map-marker-alt"></i>
                    Location
                </label>
                <select name="location" id="add-location" class="form-control" required>
                    <option value="" disabled {{ (!$oldLocation && !$oldNewLocation) ? 'selected' : '' }}>Select a location</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc }}" {{ ($oldLocation === $loc && !$oldNewLocation) ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                    <option value="other" {{ ($oldLocation === 'other' || $oldNewLocation) ? 'selected' : '' }}>Other (Add new location)</option>
                </select>
            </div>
            
            <div id="add-new-location" class="form-group" style="display: none;">
                <label for="new-location" class="form-label">
                    <i class="fas fa-plus"></i>
                    New Location
                </label>
                <input type="text" id="new-location" name="new_location" class="form-control" placeholder="Enter new location" value="{{ old('new_location') }}">
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Branch
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Branch Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">
                <i class="fas fa-edit"></i>
                Edit Branch
            </h2>
            <span class="close">&times;</span>
        </div>
        <form id="editBranchForm" method="POST" class="modal-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="edit-name" class="form-label">
                    <i class="fas fa-building"></i>
                    Branch Name
                </label>
                <input type="text" name="name" id="edit-name" class="form-control" placeholder="Enter branch name" required>
            </div>
            
            <div class="form-group">
                <label for="edit-location" class="form-label">
                    <i class="fas fa-map-marker-alt"></i>
                    Location
                </label>
                <input type="text" name="location" id="edit-location" class="form-control" placeholder="Enter location" required>
            </div>

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant')
            <div class="form-section">
                <h4 class="section-title">
                    <i class="fas fa-cog"></i>
                    Branch Settings
                </h4>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="discount_enabled" id="edit-discount-enabled">
                        <label for="edit-discount-enabled" class="checkbox-label">
                            <i class="fas fa-percentage"></i>
                            Enable Discount for Staff
                        </label>
                    </div>
                </div>
                
                <div id="edit-discount-percent-container" class="form-group" style="display: none;">
                    <label for="edit-discount-percent" class="form-label">Discount Percent (%)</label>
                    <input type="number" name="discount_percent" id="edit-discount-percent" class="form-control" min="0" max="100" value="0">
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="promo_enabled" id="edit-promo-enabled">
                        <label for="edit-promo-enabled" class="checkbox-label">
                            <i class="fas fa-tag"></i>
                            Enable Promo for Branch
                        </label>
                    </div>
                </div>
            </div>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Branch
                </button>
            </div>
        </form>
    </div>
</div>


@endsection

@section('scripts')
<script>
// Search functionality
document.getElementById('searchBranch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('.branch-row');
    
    rows.forEach(row => {
        const branchName = row.querySelector('.branch-name').textContent.toLowerCase();
        const branchLocation = row.querySelector('.branch-location').textContent.toLowerCase();
        
        if (branchName.includes(searchTerm) || branchLocation.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Modal functionality
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Open add modal
document.getElementById('openAddModal').addEventListener('click', function() {
    openModal('addModal');
});

// Open add modal from empty state
document.getElementById('openAddModalEmpty').addEventListener('click', function() {
    openModal('addModal');
});

// Close modals when clicking outside
window.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            closeModal(modal.id);
        }
    });
});

// Close modals with close buttons
document.querySelectorAll('.close').forEach(closeBtn => {
    closeBtn.addEventListener('click', function() {
        const modal = this.closest('.modal');
        closeModal(modal.id);
    });
});

// Location selection logic for add modal
document.getElementById('add-location').addEventListener('change', function() {
    const newLocationDiv = document.getElementById('add-new-location');
    const newLocationInput = document.getElementById('new-location');
    
    if (this.value === 'other') {
        newLocationDiv.style.display = 'block';
        newLocationInput.required = true;
    } else {
        newLocationDiv.style.display = 'none';
        newLocationInput.required = false;
        newLocationInput.value = '';
    }
});

// Edit modal functionality
function openEditModal(branchId, branchName, branchLocation) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editBranchForm');
    const nameInput = document.getElementById('edit-name');
    const locationInput = document.getElementById('edit-location');
    
    // Set form action
    form.action = `/branches/${branchId}`;
    
    // Populate form fields
    nameInput.value = branchName;
    locationInput.value = branchLocation;
    
    // Get branch data from the row
    const branchRow = document.querySelector(`tr[data-name="${branchName}"][data-location="${branchLocation}"]`);
    if (branchRow) {
        const discountEnabled = branchRow.getAttribute('data-discount-enabled') === '1';
        const promoEnabled = branchRow.getAttribute('data-promo-enabled') === '1';
        
        document.getElementById('edit-discount-enabled').checked = discountEnabled;
        document.getElementById('edit-promo-enabled').checked = promoEnabled;
        
        // Show/hide discount percent container
        const discountContainer = document.getElementById('edit-discount-percent-container');
        if (discountEnabled) {
            discountContainer.style.display = 'block';
        } else {
            discountContainer.style.display = 'none';
        }
    }
    
    openModal('editModal');
}

// Discount checkbox logic for edit modal
document.getElementById('edit-discount-enabled').addEventListener('change', function() {
    const container = document.getElementById('edit-discount-percent-container');
    if (this.checked) {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Set up any initial state
    const addLocationSelect = document.getElementById('add-location');
    if (addLocationSelect.value === 'other') {
        document.getElementById('add-new-location').style.display = 'block';
    }
});
</script>
@endsection
