@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
@php
    $totalItems = $items->count();
    $totalQuantity = $items->sum('quantity');
    $totalValue = $items->sum(function($it){ return ($it->price ?? 0) * ($it->quantity ?? 0); });
    $user = auth()->user();
    $branches = $user->role === 'admin' ? \App\Models\Branch::all() : \App\Models\Branch::where('id', $user->branch_id)->get();
@endphp

<style>
    .inventory-container {
        max-width: 100%;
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

    .header-actions {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-low-inventory {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
        text-decoration: none;
    }

    .btn-low-inventory:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);
        text-decoration: none;
        color: white;
    }

    .btn-add-item {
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
    }

    .btn-add-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #10b981;
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .metric-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
    }

    .metric-card.items {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }

    .metric-card.quantity {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .metric-card.value {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .metric-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .metric-card .value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .metric-card .description {
        font-size: 0.9rem;
        opacity: 0.8;
        margin-bottom: 12px;
    }

    .metric-card .additional-info {
        font-size: 0.9rem;
        opacity: 0.7;
        font-weight: 500;
    }

    .branch-tabs {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
        margin-bottom: 24px;
    }

    .branch-tab-list {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 24px;
        border-radius: 0 0 20px 20px;
    }

    .branch-tab {
        padding: 20px 24px;
        cursor: pointer;
        border: 2px solid #e2e8f0;
        background: white;
        font-weight: 600;
        color: #64748b;
        transition: all 0.3s ease;
        white-space: nowrap;
        border-radius: 16px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        min-height: 80px;
        justify-content: center;
    }

    .branch-tab::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .branch-tab:hover {
        color: #667eea;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .branch-tab:hover::before {
        transform: scaleX(1);
    }

    .branch-tab.active {
        color: white;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        transform: translateY(-2px);
    }

    .branch-tab.active::before {
        transform: scaleX(1);
        background: rgba(255, 255, 255, 0.3);
    }

    .branch-tab i {
        font-size: 1.5rem;
        margin-bottom: 4px;
    }

    .branch-tab .branch-name {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .branch-tab .branch-location {
        font-size: 0.8rem;
        opacity: 0.8;
        font-weight: 500;
    }

    .branch-content {
        padding: 32px;
    }

    .search-form {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-bottom: 24px;
    }

    .search-input-group {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 300px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-search {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    }

    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }

    .content-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
    }

    .content-tab {
        padding: 12px 24px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: white;
        color: #64748b;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .content-tab:hover {
        border-color: #667eea;
        color: #667eea;
    }

    .content-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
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
        margin-bottom: 16px;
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

    .image-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        margin-top: 8px;
    }

    .history-filters {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-bottom: 24px;
    }

    .filter-row {
        display: flex;
        gap: 16px;
        align-items: end;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 150px;
    }

    .btn-reset {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(107, 114, 128, 0.3);
        text-decoration: none;
        color: white;
    }

    @media (max-width: 1200px) {
        .branch-tab-list {
            grid-template-columns: repeat(3, 1fr);
        }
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

        .header-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .metrics-grid {
            grid-template-columns: 1fr;
        }

        .branch-tab-list {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 16px;
        }

        .branch-tab {
            min-height: 70px;
            padding: 16px 20px;
        }

        .branch-tab i {
            font-size: 1.3rem;
        }

        .branch-tab .branch-name {
            font-size: 0.9rem;
        }

        .branch-tab .branch-location {
            font-size: 0.75rem;
        }

        .search-input-group {
            flex-direction: column;
        }

        .search-input {
            min-width: auto;
        }

        .filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            min-width: auto;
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
        <h1>Inventory Management</h1>
        <p>Track and manage your inventory across all branches</p>
        
        <div class="header-actions">
            <a href="{{ route('inventory.low') }}" class="btn-low-inventory">
                <i class="bi bi-exclamation-triangle"></i> Low Inventory
            </a>
            @if(in_array(auth()->user()->role, ['admin', 'admin_assistant']))
                <button class="btn-add-item" onclick="openAddModal()">
                    <i class="bi bi-plus-circle"></i> Add Item
                </button>
            @endif
        </div>
    </div>

    <!-- Metrics Overview -->
    <div class="metrics-grid">
        <div class="metric-card items">
            <h3><i class="bi bi-box"></i> Total Items</h3>
            <div class="value">{{ $totalItems }}</div>
            <div class="description">Unique inventory items</div>
            <div class="additional-info">Across all branches</div>
        </div>

        <div class="metric-card quantity">
            <h3><i class="bi bi-hash"></i> Total Quantity</h3>
            <div class="value">{{ number_format($totalQuantity, 0) }}</div>
            <div class="description">Sum of available stock</div>
            <div class="additional-info">All units combined</div>
        </div>

        <div class="metric-card value">
            <h3><i class="bi bi-currency-dollar"></i> Inventory Value</h3>
            <div class="value">₱{{ number_format($totalValue, 2) }}</div>
            <div class="description">Estimated total value</div>
            <div class="additional-info">Quantity × Price</div>
        </div>
    </div>

    <!-- Branch Tabs -->
    <div class="branch-tabs">
        <div class="branch-tab-list">
        @foreach($branches as $branch)
                <button class="branch-tab {{ request('branch_tab', $branches->first()->id) == $branch->id ? 'active' : '' }}" 
                        onclick="switchBranch({{ $branch->id }})">
                    <i class="bi bi-building"></i>
                    <div class="branch-name">{{ $branch->name }}</div>
                    @if($branch->location)
                        <div class="branch-location">{{ $branch->location }}</div>
                    @endif
                </button>
        @endforeach
        </div>

        <div class="branch-content">
        @foreach($branches as $i => $branch)
            @php
                $isActive = request('branch_tab', $branches->first()->id) == $branch->id;
                $branchItems = $items->where('branch_id', $branch->id);
            @endphp
                <div id="branch-{{ $branch->id }}" style="display: {{ $isActive ? 'block' : 'none' }}">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('inventory.index') }}" class="search-form">
                        <div class="search-input-group">
                        <input 
                            type="text" 
                            name="search" 
                                class="search-input"
                                placeholder="Search inventory items..." 
                            value="{{ $search ?? '' }}"
                        >
                        <input type="hidden" name="branch_tab" value="{{ request('branch_tab', $branch->id) }}">
                            <button type="submit" class="btn-search">
                                <i class="bi bi-search"></i> Search
                            </button>
                    </div>
                </form>

                    <!-- Content Tabs -->
                    <div class="content-tabs">
                        <button class="content-tab {{ request('tab') !== 'history' ? 'active' : '' }}" 
                                onclick="switchTab('inventory', {{ $branch->id }})">
                            <i class="bi bi-box"></i> Inventory
                        </button>
                    @if(in_array($user->role, ['admin', 'admin_assistant']))
                            <button class="content-tab {{ request('tab') === 'history' ? 'active' : '' }}" 
                                    onclick="switchTab('history', {{ $branch->id }})">
                                <i class="bi bi-clock-history"></i> History
                            </button>
                    @endif
    </div>

                    <!-- Inventory Tab Content -->
    <div @if(request('tab') !== 'history') style="display:block" @else style="display:none" @endif id="inventory-{{ $branch->id }}">
        @if($branchItems->count())
                            <div style="overflow-x: auto;">
                                <table class="inventory-table">
                        <thead>
                            <tr>
                                            <th><i class="bi bi-image"></i> Image</th>
                                            <th><i class="bi bi-tag"></i> Name</th>
                                            <th><i class="bi bi-hash"></i> Quantity</th>
                                            <th><i class="bi bi-rulers"></i> Unit</th>
                                            <th><i class="bi bi-currency-dollar"></i> Price</th>
                                @if(in_array($user->role, ['admin','admin_assistant']))
                                                <th><i class="bi bi-gear"></i> Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($branchItems as $item)
                            <tr data-item-id="{{ $item->id }}">
                                <td>
                                                <img src="{{ $item->image_url ?? asset('images/placeholder.png') }}" alt="{{ $item->name }}" class="item-image">
                                            </td>
                                            <td>
                                                <strong>{{ $item->name }}</strong>
                                </td>
                                <td>{{ number_format($item->quantity, 0) }}</td>
                                <td>{{ $item->unit }}</td>
                                <td>₱{{ number_format($item->price, 2) }}</td>
                                @if(in_array($user->role, ['admin','admin_assistant']))
                                <td>
                                                <div class="action-buttons">
                                                    <button class="btn-edit" onclick="openEditModal({{ $item->id }})">
                                                         Edit
                                                    </button>
                                                    <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" style="display: inline;" class="confirm-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="branch_tab" value="{{ $branch->id }}">
                                        <input type="hidden" name="tab" value="{{ request('tab') }}">
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                                        <button type="submit" class="btn-delete">
                                                            Delete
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
        @else
                            <div class="no-items">
                                <i class="bi bi-inbox"></i>
                                <h3>No Inventory Items</h3>
                <p>No inventory items found for this branch.</p>
                <p>Add items to start tracking stock and pricing for this branch.</p>
                @if(in_array($user->role, ['admin','admin_assistant']))
                                    <button class="btn-add-item" onclick="openAddModal()">
                                        <i class="bi bi-plus-circle"></i> Add Item
                                    </button>
                @endif
            </div>
        @endif
    </div>

                    <!-- History Tab Content -->
    @if(in_array($user->role, ['admin', 'admin_assistant']))
    <div @if(request('tab') === 'history') style="display:block" @else style="display:none" @endif id="history-{{ $branch->id }}">
                        <form method="GET" action="{{ route('inventory.index') }}" class="history-filters">
                            <div class="filter-row">
                                <div class="filter-group">
                                    <label><i class="bi bi-person-badge"></i> Filter by Role</label>
                                    <select name="role" class="form-control" onchange="this.form.submit()">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="admin_assistant" {{ request('role') == 'admin_assistant' ? 'selected' : '' }}>Admin Assistant</option>
                <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
                                </div>

                                <div class="filter-group">
                                    <label><i class="bi bi-calendar"></i> From Date</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>

                                <div class="filter-group">
                                    <label><i class="bi bi-calendar"></i> To Date</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>

                                <div class="filter-group">
                                    <button type="submit" class="btn-search">
                                        <i class="bi bi-funnel"></i> Apply Filters
                                    </button>
                                </div>

                                <div class="filter-group">
                                    <a href="{{ route('inventory.index', array_merge(request()->except(['date_from','date_to','role','search']), ['tab' => 'history'])) }}" class="btn-reset">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </a>
                                </div>
                            </div>

            <input type="hidden" name="tab" value="history">
                            <input type="hidden" name="branch_tab" value="{{ $branch->id }}">
        </form>

        @php
            $filteredHistories = $histories->filter(function ($history) use ($branch) {
                $inBranch = $history->inventoryItem && $history->inventoryItem->branch_id == $branch->id;
                $dateFrom = request('date_from') ? \Carbon\Carbon::parse(request('date_from'))->startOfDay() : null;
                $dateTo = request('date_to') ? \Carbon\Carbon::parse(request('date_to'))->endOfDay() : null;
                $created = $history->created_at;
                $inDateRange = true;
                if ($dateFrom && $created < $dateFrom) $inDateRange = false;
                if ($dateTo && $created > $dateTo) $inDateRange = false;
                // Apply role filter if provided (keep view-level filtering in sync with controller)
                $roleFilter = request('role');
                if ($roleFilter) {
                    $userRole = $history->user ? $history->user->role : null;
                    if ($userRole !== $roleFilter) return false;
                }
                return $inBranch && $inDateRange;
            });
        @endphp

        @if($filteredHistories->count())
                        <div style="overflow-x: auto;">
                            <table class="inventory-table">
            <thead>
                <tr>
                                        <th><i class="bi bi-tag"></i> Item</th>
                                        <th><i class="bi bi-calendar"></i> Date</th>
                                        <th><i class="bi bi-person"></i> User</th>
                                        <th><i class="bi bi-gear"></i> Action</th>
                                        <th><i class="bi bi-arrow-up-down"></i> Quantity Change</th>
                                        <th><i class="bi bi-hash"></i> New Quantity</th>
                                        <th><i class="bi bi-rulers"></i> Unit</th>
                                        <th><i class="bi bi-chat-text"></i> Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($filteredHistories as $history)
                <tr>
                                        <td><strong>{{ $history->inventoryItem ? $history->inventoryItem->name : 'N/A' }}</strong></td>
                    <td>{{ $history->created_at->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $history->user ? $history->user->name : 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $history->action === 'created' ? 'success' : ($history->action === 'updated' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($history->action) }}
                                            </span>
                                        </td>
                    <td>{{ $history->quantity_change ? number_format($history->quantity_change, 2) : 'N/A' }}</td>
                    <td>{{ number_format($history->new_quantity, 2) }}</td>
                    <td>{{ $history->unit }}</td>
                    <td>{{ $history->notes ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
                        </div>
        @else
                        <div class="no-items">
                            <i class="bi bi-clock-history"></i>
                            <h3>No History Found</h3>
                            <p>No history records for this branch.</p>
                        </div>
        @endif
    </div>
    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>


   <!-- Add Item Modal -->
<div id="addItemModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
                <h5>Add New Item</h5>
            <button type="button" class="modal-close" onclick="closeAddModal()">
                <i class="bi bi-x"></i>
            </button>
            </div>
            <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label><i class="bi bi-tag"></i> Item Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-building"></i> Branch</label>
                    <select name="branch_id" class="form-control" required>
                        @if(auth()->user()->role === 'admin')
                            <option value="all">All Branches</option>
                        @endif
                        @foreach(\App\Models\Branch::all() as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-hash"></i> Quantity</label>
                    <input id="add-quantity" type="number" name="quantity" class="form-control" step="1" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-rulers"></i> Unit</label>
                    <select id="add-unit-select" name="unit" class="form-control" required>
                        @php $units = ['pcs'=>'pcs','kg'=>'kg','g'=>'g','L'=>'L','ml'=>'ml','sachet'=>'sachet','bottle'=>'bottle']; @endphp
                        @foreach($units as $k => $label)
                            <option value="{{ $k }}" {{ (old('unit', 'pcs') == $k) ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-currency-dollar"></i> Price</label>
                    <input type="number" name="price" class="form-control" step="0.01">
                </div>

                <div class="form-group">
                    <label><i class="bi bi-image"></i> Image (optional, JPEG/PNG/WebP/BMP/TIFF)</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/bmp,image/tiff" onchange="previewImage(this, 'add-image-preview')">
                    <img id="add-image-preview" class="image-preview" alt="Image Preview" style="display: none;">
                </div>
                </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle"></i> Save Item
                </button>
                </div>
            </form>
    </div>
</div>

<!-- Edit Item Modals -->
@foreach($items as $item)
<div id="editItemModal-{{ $item->id }}" class="modal">
    <div class="modal-content">
        <div class="modal-header">
                <h5>Edit Item: {{ $item->name }}</h5>
            <button type="button" class="modal-close" onclick="closeEditModal({{ $item->id }})">
                <i class="bi bi-x"></i>
            </button>
            </div>
            <form action="{{ route('inventory.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="ajax-edit-item">
                @csrf
                @method('PATCH')
                <input type="hidden" name="branch_tab" value="{{ $item->branch_id }}">
                <input type="hidden" name="tab" value="{{ request('tab') }}">
                <input type="hidden" name="search" value="{{ request('search') }}">

            <div class="modal-body">
                <div class="form-group">
                    <label><i class="bi bi-tag"></i> Item Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-hash"></i> Quantity</label>
                    <input id="edit-quantity-{{ $item->id }}" type="number" name="quantity" class="form-control" step="1" value="{{ number_format($item->quantity, 0) }}" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-rulers"></i> Unit</label>
                    <select id="edit-unit-select-{{ $item->id }}" name="unit" class="form-control" required>
                        @php $units = ['pcs'=>'pcs','kg'=>'kg','g'=>'g','L'=>'L','ml'=>'ml','sachet'=>'sachet','bottle'=>'bottle']; @endphp
                        @foreach($units as $k => $label)
                            <option value="{{ $k }}" {{ ($item->unit == $k) ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-currency-dollar"></i> Price</label>
                    <input type="number" name="price" class="form-control" step="0.01" value="{{ $item->price }}">
                </div>

                <div class="form-group">
                    <label><i class="bi bi-image"></i> Image (optional, JPEG/PNG/WebP/BMP/TIFF)</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/bmp,image/tiff" onchange="previewImage(this, 'edit-image-preview-{{ $item->id }}')">
                    @if($item->image_url)
                        <small style="color: #64748b; font-size: 0.875rem; margin-top: 4px; display: block;">
                            Current image: <a href="{{ $item->image_url }}" target="_blank" style="color: #667eea;">View</a>
                        </small>
                        <img src="{{ $item->image_url }}" alt="Current Image" class="image-preview" onerror="this.src='{{ asset('images/placeholder.png') }}';">
                    @endif
                    <img id="edit-image-preview-{{ $item->id }}" class="image-preview" alt="Image Preview" style="display: none;">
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

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Branch switching functionality
    window.switchBranch = function(branchId) {
        // Hide all branch contents
        document.querySelectorAll('[id^="branch-"]').forEach(content => {
            content.style.display = 'none';
        });
        
        // Show selected branch content
        const selectedBranch = document.getElementById('branch-' + branchId);
        if (selectedBranch) {
            selectedBranch.style.display = 'block';
        }
        
        // Update active tab
        document.querySelectorAll('.branch-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Find and activate the clicked tab
        const clickedTab = document.querySelector(`[onclick*="switchBranch(${branchId})"]`);
        if (clickedTab) {
            clickedTab.classList.add('active');
        }
        
        // Update URL
        const url = new URL(window.location);
        url.searchParams.set('branch_tab', branchId);
        window.history.pushState({}, '', url);
    };

    // Tab switching functionality
    window.switchTab = function(tabType, branchId) {
        console.log('Switching to tab:', tabType, 'for branch:', branchId);
        
        const inventoryTab = document.getElementById('inventory-' + branchId);
        const historyTab = document.getElementById('history-' + branchId);
        
        console.log('Found inventory tab:', inventoryTab);
        console.log('Found history tab:', historyTab);
        
        if (tabType === 'inventory') {
            if (inventoryTab) inventoryTab.style.display = 'block';
            if (historyTab) historyTab.style.display = 'none';
        } else {
            if (inventoryTab) inventoryTab.style.display = 'none';
            if (historyTab) historyTab.style.display = 'block';
        }
        
        // Update active tab buttons for this branch
        const branchContent = document.getElementById('branch-' + branchId);
        if (branchContent) {
            const tabButtons = branchContent.querySelectorAll('.content-tab');
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Find and activate the clicked tab
            const clickedTab = branchContent.querySelector(`[onclick*="switchTab('${tabType}', ${branchId})"]`);
            if (clickedTab) {
                clickedTab.classList.add('active');
                console.log('Activated tab:', clickedTab);
            }
        }
        
        // Update URL
        const url = new URL(window.location);
        url.searchParams.set('tab', tabType);
        window.history.pushState({}, '', url);
    };

    // Modal functionality
    window.openAddModal = function() {
        document.getElementById('addItemModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    };

    window.closeAddModal = function() {
        document.getElementById('addItemModal').style.display = 'none';
        document.body.style.overflow = '';
    };

    window.openEditModal = function(itemId) {
        document.getElementById('editItemModal-' + itemId).style.display = 'flex';
        document.body.style.overflow = 'hidden';
    };

    window.closeEditModal = function(itemId) {
        document.getElementById('editItemModal-' + itemId).style.display = 'none';
        document.body.style.overflow = '';
    };

    // Image preview functionality
    window.previewImage = function(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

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
    const deleteForms = document.querySelectorAll('form[action*="destroy"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                this.submit();
            }
        });
    });

    // Initialize active states based on URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const activeBranch = urlParams.get('branch_tab') || '{{ $branches->first()->id }}';
    const activeTab = urlParams.get('tab') || 'inventory';
    
    // Set active branch tab
    document.querySelectorAll('.branch-tab').forEach(tab => {
        if (tab.onclick && tab.onclick.toString().includes(`switchBranch(${activeBranch})`)) {
            tab.classList.add('active');
        }
    });
    
    // Set active content tab for the active branch
    const activeBranchContent = document.getElementById('branch-' + activeBranch);
    if (activeBranchContent) {
        const tabButtons = activeBranchContent.querySelectorAll('.content-tab');
        tabButtons.forEach(tab => {
            if (tab.onclick && tab.onclick.toString().includes(`switchTab('${activeTab}', ${activeBranch})`)) {
                tab.classList.add('active');
            }
        });
    }
    
    // Show the correct branch content
    document.querySelectorAll('[id^="branch-"]').forEach(content => {
        content.style.display = 'none';
    });
    const selectedBranch = document.getElementById('branch-' + activeBranch);
    if (selectedBranch) {
        selectedBranch.style.display = 'block';
    }

    // Adjust quantity step based on unit selection (add modal)
    const addUnitSelect = document.getElementById('add-unit-select');
    const addQuantity = document.getElementById('add-quantity');
    function updateStepForUnit(selectEl, qtyEl) {
        if (!selectEl || !qtyEl) return;
        const unit = selectEl.value;
        if (unit === 'kg' || unit === 'L') {
            qtyEl.step = '0.01';
            qtyEl.value = parseFloat(qtyEl.value) || '';
        } else if (unit === 'g' || unit === 'ml') {
            // keep integer quantities for g/ml or you can change to 1
            qtyEl.step = '1';
            qtyEl.value = Math.round(qtyEl.value) || '';
        } else {
            qtyEl.step = '1';
            qtyEl.value = Math.round(qtyEl.value) || '';
        }
    }
    if (addUnitSelect && addQuantity) {
        updateStepForUnit(addUnitSelect, addQuantity);
        addUnitSelect.addEventListener('change', function() {
            updateStepForUnit(addUnitSelect, addQuantity);
        });
    }

    // Edit modals: attach listeners for each edit unit select found
    document.querySelectorAll('select[id^="edit-unit-select-"]').forEach(selectEl => {
        const id = selectEl.id.replace('edit-unit-select-', '');
        const qtyEl = document.getElementById('edit-quantity-' + id);
        if (!qtyEl) return;
        // initialize
        updateStepForUnit(selectEl, qtyEl);
        selectEl.addEventListener('change', function() {
            updateStepForUnit(selectEl, qtyEl);
        });
    });

    // AJAX edit handling for inventory items: submit edit forms via fetch, update row in-place, avoid full reload
    document.querySelectorAll('form.ajax-edit-item').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
            }

            const action = form.getAttribute('action');
            const fd = new FormData(form);

            fetch(action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: fd
            }).then(r => r.json())
            .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
                }
                if (data && data.success) {
                    // close modal
                    const modal = form.closest('.modal');
                    if (modal) { modal.style.display = 'none'; document.body.style.overflow = ''; }

                    // update row in-place
                    const it = data.item;
                    const row = document.querySelector(`tr[data-item-id="${it.id}"]`);
                    if (row) {
                        row.querySelector('td:nth-child(2) strong').textContent = it.name;
                        row.querySelector('td:nth-child(3)').textContent = it.quantity_formatted;
                        row.querySelector('td:nth-child(4)').textContent = it.unit;
                        const priceTd = row.querySelector('td:nth-child(5)');
                        if (priceTd) priceTd.textContent = it.price_formatted || '';

                        // If branch changed (shouldn't normally for inventory items), move row
                        const currentPane = row.closest('[id^="branch-"]');
                        const targetPane = document.getElementById('branch-' + it.branch_id);
                        if (targetPane && currentPane && currentPane.id !== targetPane.id) {
                            const targetTbody = targetPane.querySelector('tbody');
                            if (targetTbody) {
                                // update delete form's hidden branch_tab input
                                const deleteForm = row.querySelector('form[action*="destroy"]');
                                if (deleteForm) {
                                    let input = deleteForm.querySelector('input[name="branch_tab"]');
                                    if (!input) {
                                        input = document.createElement('input');
                                        input.type = 'hidden';
                                        input.name = 'branch_tab';
                                        deleteForm.appendChild(input);
                                    }
                                    input.value = it.branch_id;
                                }
                                targetTbody.appendChild(row);
                            }
                        }

                        // show flash
                        showTempFlash('success', data.message || 'Item updated successfully.');
                    } else {
                        // fallback: reload
                        window.location.reload();
                    }
                } else if (data && data.errors) {
                    const errors = data.errors;
                    const errHtml = Object.values(errors).flat().map(e => `<div class="error-message"><i class="bi bi-exclamation-circle"></i> ${e}</div>`).join('');
                    const modalBody = form.querySelector('.modal-body') || form;
                    modalBody.insertAdjacentHTML('afterbegin', errHtml);
                } else {
                    alert(data.message || 'Update failed');
                }
            }).catch(err => {
                console.error('Failed to update item', err);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
                }
                alert('An error occurred while updating the item.');
            });
        });
    });

    function showTempFlash(type, message) {
        // Try to reuse global flash element
        const globalFlash = document.getElementById('flash-message');
        if (globalFlash) {
            globalFlash.className = 'flash-popup flash-' + (type === 'error' ? 'error' : 'success') + ' show';
            const content = globalFlash.querySelector('.flash-content');
            if (content) content.innerHTML = message;
            setTimeout(() => globalFlash.classList.remove('show'), 4000);
            return;
        }
        const tmp = document.createElement('div');
        tmp.className = 'flash-popup flash-' + (type === 'error' ? 'error' : 'success') + ' show';
        tmp.style.position = 'fixed'; tmp.style.right = '24px'; tmp.style.top = '90px'; tmp.style.zIndex = 1100; tmp.style.minWidth = '260px'; tmp.style.padding = '12px 14px'; tmp.style.borderRadius = '12px'; tmp.style.background = (type === 'error' ? '#ef4444' : '#10b981'); tmp.style.color = '#fff';
        tmp.innerHTML = `<div class="flash-body"><div class="flash-content">${message}</div></div>`;
        document.body.appendChild(tmp);
        setTimeout(() => { tmp.remove(); }, 4200);
    }
});
</script>
@endsection

