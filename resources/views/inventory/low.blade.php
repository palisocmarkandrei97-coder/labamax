@extends('layouts.app')

@section('title', 'Low Inventory')
@section('content')
<style>
    .inventory-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .inventory-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .inventory-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .inventory-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
        margin-bottom: 24px;
    }

    .search-export-bar {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 300px;
        padding: 12px 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        font-size: 1rem;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .search-input:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
    }

    .export-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .branch-section {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
        margin-bottom: 24px;
    }

    .branch-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 24px 32px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .branch-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .branch-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .branch-details h3 {
        margin: 0;
        font-weight: 700;
        color: #1a202c;
        font-size: 1.3rem;
    }

    .branch-details p {
        margin: 4px 0 0 0;
        color: #64748b;
        font-size: 0.9rem;
    }

    .branch-stats {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-badge {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .items-count {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .inventory-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .inventory-table th {
        padding: 16px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .inventory-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
        vertical-align: middle;
    }

    .inventory-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .item-image {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }

    .quantity-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quantity-value {
        font-weight: 600;
        color: #1a202c;
    }

    .low-badge {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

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
    }

    .btn-delete:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .no-items {
        text-align: center;
        padding: 60px 32px;
        color: #64748b;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
        margin: 32px 0;
    }

    .no-items i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 16px;
    }

    .no-items h3 {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .no-items p {
        color: #64748b;
        font-size: 0.9rem;
    }

    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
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
        font-weight: 700;
        font-size: 1.2rem;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 4px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .modal-body {
        padding: 32px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .modal-footer {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 0 0 20px 20px;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-cancel {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(107, 114, 128, 0.3);
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    @media (max-width: 768px) {
        .inventory-container {
            padding: 16px;
        }

        .inventory-header {
            padding: 24px;
        }

        .inventory-header h1 {
            font-size: 2rem;
        }

        .search-export-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input {
            min-width: auto;
        }

        .branch-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .branch-stats {
            flex-wrap: wrap;
        }

        .inventory-table {
            font-size: 0.875rem;
        }

        .inventory-table th,
        .inventory-table td {
            padding: 12px 8px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .modal-content {
            width: 95%;
            margin: 20px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 20px 24px;
            flex-direction: column;
        }
    }
</style>

<div class="inventory-container">
    <!-- Inventory Header -->
    <div class="inventory-header">
        <h1>Low Inventory</h1>
        
    <p>Items below reorder threshold (quantity &lt; 20)</p>
    
        
        <div class="search-export-bar">
            <div style="display:flex;gap:12px;align-items:center;flex:1;">
                <input id="searchInput" type="search" class="search-input" placeholder="Search item name or unit...">
                <button id="exportBtn" type="button" class="export-btn" aria-label="Export visible low inventory as CSV" title="Export CSV">
                    <i class="bi bi-download"></i> Export CSV
                </button>
            </div>
            <a href="{{ route('inventory.index', array_merge(request()->except(['_token']), ['branch_tab' => request('branch_tab'), 'tab' => request('tab')])) }}" style="margin-left:auto;background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:white;padding:10px 18px;border-radius:10px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if($items->count())
        @php
            $user = auth()->user();
            $branches = $user->role === 'admin'
                ? \App\Models\Branch::all()
                : \App\Models\Branch::where('id', $user->branch_id)->get();
        @endphp

        @foreach($branches as $branch)
            @php $branchItems = $items->where('branch_id', $branch->id); @endphp
            @if($branchItems->count())
                <div class="branch-section">
                    <div class="branch-header">
                        <div class="branch-info">
                            <div class="branch-icon">
                                {{ strtoupper(substr($branch->name, 0, 1)) }}
                            </div>
                            <div class="branch-details">
                                <h3>{{ $branch->name }}</h3>
                                <p>Low inventory items</p>
                            </div>
                        </div>
                        <div class="branch-stats">
                            <div class="items-count">
                                <i class="bi bi-box"></i> {{ $branchItems->count() }} item(s)
                            </div>
                            <div class="stat-badge">
                                <i class="bi bi-exclamation-triangle"></i> Low Stock
                        </div>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="inventory-table" data-branch-id="{{ $branch->id }}">
                                <thead>
                                    <tr>
                                    <th><i class="bi bi-image"></i> Image</th>
                                    <th><i class="bi bi-tag"></i> Name</th>
                                    <th><i class="bi bi-hash"></i> Quantity</th>
                                    <th><i class="bi bi-rulers"></i> Unit</th>
                                    <th><i class="bi bi-currency-dollar"></i> Price</th>
                                        @if(in_array($user->role,['admin','admin_assistant']))
                                        <th><i class="bi bi-gear"></i> Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($branchItems as $item)
                                    <tr id="inventory-item-{{ $item->id }}" data-item-name="{{ strtolower($item->name) }}" data-item-unit="{{ strtolower($item->unit ?? '') }}">
                                        <td>
                                        <img src="{{ $item->image_url ?? 'https://via.placeholder.com/48?text=IMG' }}" alt="{{ $item->name }}" class="item-image">
                                    </td>
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        </td>
                                        <td>
                                        <div class="quantity-cell">
                                            <span class="quantity-value">{{ number_format($item->quantity, 0) }}</span>
                                                @if($item->quantity < 20)
                                                <span class="low-badge">LOW</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $item->unit }}</td>
                                        <td>₱{{ number_format($item->price ?? 0, 2) }}</td>
                                        @if(in_array($user->role,['admin','admin_assistant']))
                                        <td>
                                        <div class="action-buttons">
                                            <button class="btn-edit" onclick="openEditModal({{ $item->id }})" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                                </button>
                                            <form class="deleteInventoryForm" action="{{ route('inventory.destroy', $item->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                <button type="submit" class="btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this item?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                                </form>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>
                </div>
            @endif
        @endforeach
    @else
        <div class="no-items">
            <i class="bi bi-inbox"></i>
            <h3>No Low Inventory Items</h3>
            <p>No items found below reorder threshold (quantity &lt; 20)</p>
        </div>
    @endif

    @foreach($items as $item)
    <div id="editItemModal-{{ $item->id }}" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                    <h5>Edit Item: {{ $item->name }}</h5>
                <button type="button" class="modal-close" onclick="closeEditModal({{ $item->id }})">
                    <i class="bi bi-x"></i>
                </button>
                </div>

                <form action="{{ route('inventory.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="return_to" value="low">
                <div class="modal-body">
                    <div class="form-group">
                        <label><i class="bi bi-tag"></i> Item Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                        </div>
                    <div class="form-group">
                        <label><i class="bi bi-hash"></i> Quantity</label>
                        <input type="number" name="quantity" class="form-control" step="1" value="{{ number_format($item->quantity, 0) }}" required>
                        </div>
                    <div class="form-group">
                        <label><i class="bi bi-rulers"></i> Unit</label>
                        <input type="hidden" name="unit" value="pcs">
                        <input type="text" class="form-control" value="pcs" disabled>
                        </div>
                    <div class="form-group">
                        <label><i class="bi bi-currency-dollar"></i> Price</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="{{ $item->price }}" required>
                        </div>
                    <div class="form-group">
                        <label><i class="bi bi-image"></i> Image (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                            @if($item->image_url)
                            <small style="color: #64748b; font-size: 0.875rem; margin-top: 4px; display: block;">
                                Current image: <a href="{{ $item->image_url }}" target="_blank" style="color: #667eea;">View</a>
                            </small>
                            @endif
                        </div>
                    </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal({{ $item->id }})">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle"></i> Save Changes
                    </button>
                    </div>
                </form>
        </div>
    </div>
    @endforeach
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const tables = document.querySelectorAll('.inventory-table');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        tables.forEach(table => {
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const itemName = row.getAttribute('data-item-name') || '';
                const itemUnit = row.getAttribute('data-item-unit') || '';
                
                if (itemName.includes(searchTerm) || itemUnit.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    // Export functionality
    const exportBtn = document.getElementById('exportBtn');
    exportBtn.addEventListener('click', function() {
        const csvData = [];
        const headers = ['Branch', 'Item Name', 'Quantity', 'Unit', 'Price'];
        csvData.push(headers.join(','));
        
        tables.forEach(table => {
            const branchId = table.getAttribute('data-branch-id');
            const branchName = table.closest('.branch-section').querySelector('.branch-details h3').textContent;
            const rows = table.querySelectorAll('tbody tr:not([style*="display: none"])');
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    const itemName = cells[1].textContent.trim();
                    const quantity = cells[2].querySelector('.quantity-value').textContent.trim();
                    const unit = cells[3].textContent.trim();
                    const price = cells[4].textContent.trim().replace('₱', '');
                    
                    csvData.push([branchName, itemName, quantity, unit, price].join(','));
                }
            });
        });
        
        const csvContent = csvData.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'low_inventory_' + new Date().toISOString().split('T')[0] + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    });

    // Modal functionality
    window.openEditModal = function(itemId) {
        const modal = document.getElementById('editItemModal-' + itemId);
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeEditModal = function(itemId) {
        const modal = document.getElementById('editItemModal-' + itemId);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    };

    // If URL contains ?item_id=..., scroll to and highlight that item
    (function() {
        const params = new URLSearchParams(window.location.search);
        const targetId = params.get('item_id');
        if (!targetId) return;
        const row = document.getElementById('inventory-item-' + targetId);
        if (!row) return;
        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        row.style.transition = 'background-color 0.5s ease';
        const original = row.style.backgroundColor;
        row.style.backgroundColor = '#fff7ed'; // highlight
        setTimeout(() => { row.style.backgroundColor = original || ''; }, 3000);
    })();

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
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
            }
        });
    });

    // Delete confirmation enhancement
    const deleteForms = document.querySelectorAll('.deleteInventoryForm');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                this.submit();
            }
        });
    });
});
</script>
@endsection