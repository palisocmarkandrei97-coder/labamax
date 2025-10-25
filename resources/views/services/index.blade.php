@extends('layouts.app')

@section('title', 'Service Types')

@section('content')
<style>
    .services-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
    }

    .services-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .services-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .services-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 8px 0;
        position: relative;
        z-index: 1;
    }

    .services-header p {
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

    .add-service-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* green gradient */
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.12);
    }

    .add-service-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(5, 150, 105, 0.18);
        text-decoration: none;
        color: white;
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

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .metric-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .metric-card.most-used::before {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .metric-card.least-used::before {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .metric-card.most-expensive::before {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .metric-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .metric-card-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
    }

    .metric-card.most-used .metric-card-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .metric-card.least-used .metric-card-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .metric-card.most-expensive .metric-card-icon {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .metric-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .metric-card-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 8px 0;
    }

    .metric-card-description {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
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
        padding: 24px;
    }

    .services-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .services-table th {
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

    .services-table th i {
        margin-right: 8px;
        color: #667eea;
    }

    .services-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .services-table tbody tr {
        transition: all 0.3s ease;
    }

    .services-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .service-name {
        font-weight: 600;
        color: #1f2937;
    }

    .service-price {
        font-weight: 700;
        color: #059669;
        font-size: 1.1rem;
    }

    .service-branch {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .service-description {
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

    .no-services {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .no-services i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 20px;
    }

    .no-services h3 {
        color: #374151;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .no-services p {
        margin: 0;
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

    .modal-header h3 {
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

    .inventory-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
        border-left: 4px solid #667eea;
    }

    .inventory-section h4 {
        margin: 0 0 16px 0;
        color: #374151;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .inventory-item {
        display: flex;
        gap: 12px;
        align-items: end;
        margin-bottom: 12px;
    }

    .inventory-item select,
    .inventory-item input {
        flex: 1;
    }

    .inventory-item .remove-item {
        background: #ef4444;
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .add-inventory-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .add-inventory-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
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

    .warning-message {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 12px 16px;
        border-radius: 8px;
        margin-top: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 1200px) {
        .branch-tab-list {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .services-container {
            padding: 16px;
        }

        .services-header {
            padding: 24px;
        }

        .services-header h1 {
            font-size: 2rem;
        }

        .header-actions {
            flex-direction: column;
            gap: 12px;
        }

        .search-input {
            max-width: none;
        }

        .metrics-grid {
            grid-template-columns: 1fr;
            gap: 16px;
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

        .services-table {
            overflow-x: auto;
        }

        .services-table table {
            min-width: 600px;
        }

        .modal-content {
            width: 95%;
            margin: 20px;
        }

        .inventory-item {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<div class="services-container">
    <div class="services-header">
        <h1><i class="bi bi-gear"></i> Service Management</h1>
        <p>Manage service types, pricing, and branch assignments</p>
        
        <div class="header-actions">
            <input id="searchService" type="text" class="search-input" placeholder="Search services by name...">
            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant')
                <button onclick="openAddModal()" class="add-service-btn">
                    <i class="bi bi-plus-circle-fill"></i> Add Service
                </button>
            @endif
        </div>
    </div>

    {{-- Flash messages are handled globally via the popup partial in the layout. --}}

    @php
        $allServices = collect($servicesByBranch)->flatMap(fn($b) => $b['services']);
        $totalServices = $allServices->count();
        $avgPrice = $allServices->count() ? number_format($allServices->avg('price'), 2) : '0.00';
        $mostExpensive = $allServices->sortByDesc('price')->first();

        try {
            $svcCounts = \Illuminate\Support\Facades\DB::table('laundry_transactions')
                ->select('service_type_id', \Illuminate\Support\Facades\DB::raw('count(*) as cnt'))
                ->groupBy('service_type_id')
                ->orderByDesc('cnt')
                ->get();

            $most = $svcCounts->first();
            $least = $svcCounts->last();

            $mostServiceName = $most ? (\App\Models\ServiceType::find($most->service_type_id)->name ?? 'N/A') : 'N/A';
            $leastServiceName = $least ? (\App\Models\ServiceType::find($least->service_type_id)->name ?? 'N/A') : 'N/A';
            $mostServiceCount = $most ? $most->cnt : 0;
            $leastServiceCount = $least ? $least->cnt : 0;
        } catch (\Throwable $e) {
            $mostServiceName = 'N/A';
            $leastServiceName = 'N/A';
            $mostServiceCount = 0;
            $leastServiceCount = 0;
        }
    @endphp

    <div class="metrics-grid">
        <div class="metric-card most-used">
            <div class="metric-card-header">
                <div class="metric-card-icon">
                    <i class="bi bi-trophy"></i>
        </div>
                <div class="metric-card-title">Most Used Service</div>
    </div>
            <div class="metric-card-value">{{ $mostServiceName }}</div>
            <div class="metric-card-description">{{ $mostServiceCount }} transactions</div>
        </div>

        <div class="metric-card least-used">
            <div class="metric-card-header">
                <div class="metric-card-icon">
                    <i class="bi bi-graph-down"></i>
            </div>
                <div class="metric-card-title">Least Used Service</div>
            </div>
            <div class="metric-card-value">{{ $leastServiceName }}</div>
            <div class="metric-card-description">{{ $leastServiceCount }} transactions</div>
        </div>

        <div class="metric-card most-expensive">
            <div class="metric-card-header">
                <div class="metric-card-icon">
                    <i class="bi bi-currency-dollar"></i>
            </div>
                <div class="metric-card-title">Most Expensive Service</div>
            </div>
            <div class="metric-card-value">{{ $mostExpensive ? '₱' . number_format($mostExpensive->price,2) : 'N/A' }}</div>
            <div class="metric-card-description">{{ $mostExpensive ? $mostExpensive->name : 'No services' }}</div>
        </div>
    </div>

    <!-- Add Service Modal -->
    <div id="addServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="bi bi-plus-circle"></i> Add New Service Type</h3>
                <button type="button" class="modal-close" onclick="closeAddModal()">
                    <i class="bi bi-x"></i>
                </button>
            </div>

            <div class="modal-body">
                {{-- Modal-level flash messages will also surface via the global popup. --}}

                <form action="{{ route('services.store') }}" method="POST" id="serviceForm">
                    @csrf
                    <div class="form-group">
                        <label for="service_name"><i class="bi bi-tag"></i> Service Name</label>
                        <input id="service_name" type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="Enter service name">
                        @error('name')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="service_price"><i class="bi bi-currency-dollar"></i> Price (₱)</label>
                        <input id="service_price" type="number" step="0.01" name="price" class="form-control" required value="{{ old('price') }}" placeholder="0.00">
                        @error('price')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="service_branch"><i class="bi bi-building"></i> Branch</label>
                        <select id="service_branch" name="branch_id" class="form-control">
                            <option value="">Select Branch</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                            @if(Auth::user()->role === 'admin')
                                <option value="all" {{ old('branch_id') == 'all' ? 'selected' : '' }}>All Branches</option>
                            @endif
                        </select>
                        @error('branch_id')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <div id="branch-warning" class="warning-message" style="display:none;">
                            <i class="bi bi-exclamation-triangle"></i>
                            <span></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="service_description"><i class="bi bi-chat-text"></i> Description</label>
                        <textarea id="service_description" name="description" class="form-control" rows="3" placeholder="Enter service description">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="inventory-section">
                        <h4><i class="bi bi-box"></i> Inventory Items (Optional)</h4>
                        <div id="inventory-items">
                            <div class="inventory-item">
                                <select name="inventory_items[0][inventory_id]" class="form-control inventory-dropdown" disabled>
                                    <option value="">Select Item (Optional)</option>
                                </select>
                                <input type="number" step="0.01" name="inventory_items[0][quantity]" class="form-control" placeholder="Qty" disabled>
                                <input type="text" name="inventory_items[0][unit]" class="form-control" placeholder="Unit" readonly disabled>
                                <button type="button" class="remove-item" disabled>×</button>
                            </div>
                        </div>
                        <button type="button" id="add-inventory-item" class="add-inventory-btn" disabled>
                            <i class="bi bi-plus-circle"></i> Add Inventory Item
                        </button>
                    </div>
                </form>
                    </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" form="serviceForm" class="btn-save" id="saveServiceBtn">
                    <i class="bi bi-check-circle"></i> Save Service
                </button>
                    </div>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="editServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="bi bi-pencil"></i> Edit Service</h3>
                <button type="button" class="modal-close" onclick="closeEditModal()">
                    <i class="bi bi-x"></i>
                </button>
            </div>

            <div class="modal-body" id="editServiceModalBody">
                <div style="text-align: center; padding: 40px; color: #6b7280;">
                    <i class="bi bi-hourglass-split" style="font-size: 2rem; margin-bottom: 16px;"></i>
                    <p>Loading service details...</p>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="submit" form="editServiceForm" class="btn-save" id="saveEditServiceBtn" style="display: none;">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <template id="inventory-options-template">
        <option value="">Select Item (Optional)</option>
        @foreach ($inventoryItems as $item)
            <option value="{{ $item->id }}" data-unit="{{ $item->unit }}">{{ $item->name }} ({{ $item->unit }})</option>
        @endforeach
    </template>

    @if($servicesByBranch->isEmpty())
        <div class="no-services">
            <i class="bi bi-gear"></i>
            <h3>No Services Found</h3>
            <p>No services have been created yet.</p>
            <p>Add your first service to get started with service management.</p>
        </div>
    @else
        <div class="branch-tabs">
        <div class="branch-tab-list">
        @foreach($servicesByBranch as $branchId => $branchData)
            @php $activeTab = request()->query('branch_tab') ? (request()->query('branch_tab') == $branchId) : $loop->first; @endphp
            <button class="branch-tab {{ $activeTab ? 'active' : '' }}" data-branch-id="{{ $branchId }}">
                        <i class="bi bi-building"></i>
                        <div class="branch-name">{{ $branchData['branch'] ? $branchData['branch']->name : 'Unassigned' }}</div>
                        @if($branchData['branch'] && $branchData['branch']->location)
                            <div class="branch-location">{{ $branchData['branch']->location }}</div>
                        @endif
                    </button>
            @endforeach
            </div>

            <div class="branch-content">
        @foreach($servicesByBranch as $branchId => $branchData)
            @php $show = request()->query('branch_tab') ? (request()->query('branch_tab') == $branchId) : $loop->first; @endphp
            <div id="branch-{{ $branchId }}" style="display: {{ $show ? 'block' : 'none' }}">
                    @if(count($branchData['services']) === 0)
                            <div class="no-services">
                                <i class="bi bi-gear"></i>
                                <h3>No Services Found</h3>
                                <p>No services found for this branch.</p>
                            </div>
                    @else
                        <div>
                                <h3 style="margin: 0 0 20px 0; color: #1f2937; font-weight: 700; display: flex; align-items: center; gap: 12px;">
                                    <i class="bi bi-list-ul"></i> Service List ({{ count($branchData['services']) }})
                                </h3>
                                <div style="overflow-x: auto;">
                                    <table class="services-table">
                                <thead>
                                    <tr>
                                                <th><i class="bi bi-tag"></i> Name</th>
                                                <th><i class="bi bi-currency-dollar"></i> Price</th>
                                                <th><i class="bi bi-building"></i> Branch</th>
                                                <th><i class="bi bi-chat-text"></i> Description</th>
                                                <th><i class="bi bi-gear"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($branchData['services'] as $service)
                                                <tr data-service-id="{{ $service->id }}" data-name="{{ strtolower($service->name) }}" class="hover-row">
                                                    <td><span class="service-name">{{ $service->name }}</span></td>
                                                    <td><span class="service-price">₱{{ number_format($service->price, 2) }}</span></td>
                                                    <td>
                                                        <span class="service-branch">
                                                            <i class="bi bi-building"></i>
                                                            {{ $service->branch ? $service->branch->name : 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td><span class="service-description">{{ $service->description ?? 'N/A' }}</span></td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <button onclick="openEditModal('{{ route('services.edit', $service) }}?branch_tab={{ $branchId }}')" class="btn-edit">
                                                                <i class="bi bi-pencil"></i> Edit
                                                            </button>
                                                @if (auth()->user()->role === 'admin' || (auth()->user()->role === 'admin_assistant' && $service->branch_id === auth()->user()->branch_id))
                                                                <form class="deleteServiceForm confirm-delete-form" action="{{ route('services.destroy', $service) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="branch_tab" value="{{ $branchId }}">
                                                                    <button type="submit" class="btn-delete">
                                                                        <i class="bi bi-trash"></i> Delete
                                                                    </button>
                                                    </form>
                                                @endif
                                                        </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                                </div>
                        </div>
                    @endif
                </div>
            @endforeach
            </div>
        </div>
    @endif
</div>



@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Branch tab switching functionality
    const branchTabs = document.querySelectorAll('.branch-tab');
    const branchPanes = document.querySelectorAll('[id^="branch-"]');

    branchTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const branchId = this.dataset.branchId;

            // Toggle active class on tabs
            branchTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Show the selected branch pane, hide the rest
            branchPanes.forEach(pane => {
                if(pane.id === 'branch-' + branchId) {
                    pane.style.display = 'block';
                } else {
                    pane.style.display = 'none';
                }
            });
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchService');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('tbody tr.hover-row').forEach(row => {
                const name = (row.dataset.name || '').toLowerCase();
                row.style.display = (!query || name.includes(query)) ? '' : 'none';
            });
        });
    }

    // Modal functionality
    const addServiceModal = document.getElementById('addServiceModal');
    
    function openAddModal() {
        if (addServiceModal) {
            addServiceModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const nameInput = document.getElementById('service_name');
                if (nameInput) nameInput.focus();
            }, 100);
        }
    }

    function closeAddModal() {
        if (addServiceModal) {
            addServiceModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Close modal when clicking outside
    if (addServiceModal) {
        addServiceModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddModal();
            }
        });
    }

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

    // Edit modal functionality
    const editServiceModal = document.getElementById('editServiceModal');
    
    function openEditModal(editUrl) {
        if (editServiceModal) {
            editServiceModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Show loading state
            const modalBody = document.getElementById('editServiceModalBody');
            const saveBtn = document.getElementById('saveEditServiceBtn');
            
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #6b7280;">
                    <i class="bi bi-hourglass-split" style="font-size: 2rem; margin-bottom: 16px;"></i>
                    <p>Loading service details...</p>
                </div>
            `;
            saveBtn.style.display = 'none';
            
            // Fetch edit form
            fetch(editUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to load edit form');
                }
                return response.text();
            })
            .then(html => {
                modalBody.innerHTML = html;
                saveBtn.style.display = 'inline-flex';
                
                // Initialize inventory management for edit form
                initializeEditFormInventory();
            })
            .catch(error => {
                console.error('Error loading edit form:', error);
                modalBody.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #ef4444;">
                        <i class="bi bi-exclamation-triangle" style="font-size: 2rem; margin-bottom: 16px;"></i>
                        <p>Error loading edit form: ${error.message}</p>
                    </div>
                `;
            });
        }
    }

    function closeEditModal() {
        if (editServiceModal) {
            editServiceModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Initialize inventory management for edit form
    function initializeEditFormInventory() {
        const editBranchSelect = document.getElementById("edit_service_branch");
        const editWarningBox = document.getElementById("edit-branch-warning");
        const editAddBtn = document.getElementById("edit-add-inventory-item");
        const editInventoryContainer = document.getElementById("edit-inventory-items");

        if (!editBranchSelect || !editInventoryContainer) return;

        const fetchUrl = "{{ route('services.inventory-items') }}";
        let editInventoryOptions = [];

        function buildOptionsHtml(items) {
            let html = '<option value="">Select Item (Optional)</option>';
            items.forEach(item => {
                const id = item.id ?? '';
                const unit = item.unit ?? '';
                const name = item.name ?? '';
                html += `<option value="${id}" data-unit="${unit}">${name} (${unit})</option>`;
            });
            return html;
        }

        function enableEditInventory() {
            if (editAddBtn) editAddBtn.disabled = false;
            editInventoryContainer.querySelectorAll("select,input,button").forEach(el => el.disabled = false);
            editInventoryContainer.querySelectorAll(".inventory-dropdown").forEach(sel => sel.innerHTML = buildOptionsHtml(editInventoryOptions));
        }

        function disableEditInventory() {
            if (editAddBtn) editAddBtn.disabled = true;
            editInventoryContainer.querySelectorAll("select,input,button").forEach(el => el.disabled = true);
            editInventoryContainer.querySelectorAll(".inventory-dropdown").forEach(sel => sel.innerHTML = '<option value="">Select Item (Optional)</option>');
        }

        editBranchSelect.addEventListener("change", () => {
            const selected = editBranchSelect.value;
            if (selected) {
                if (editWarningBox) { 
                    editWarningBox.style.display = 'none'; 
                }
                
                fetch(fetchUrl + '?branch_id=' + encodeURIComponent(selected), { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } 
                })
                    .then(r => r.json())
                    .then(data => {
                        if (!data || (Array.isArray(data) && data.length === 0) || data.error) {
                            editInventoryOptions = [];
                            if (editWarningBox) { 
                                editWarningBox.querySelector('span').textContent = 'No inventory items available for the selected branch.';
                                editWarningBox.style.display = 'block'; 
                            }
                            disableEditInventory();
                            return;
                        }

                        let items = data;
                        if (selected === 'all') {
                            items = Array.isArray(data) ? data.filter(i => !i.missing_branches || (Array.isArray(i.missing_branches) && i.missing_branches.length === 0)) : [];
                        }

                        editInventoryOptions = Array.isArray(items) ? items : [];
                        if (editInventoryOptions.length === 0) {
                            if (editWarningBox) { 
                                editWarningBox.querySelector('span').textContent = 'No inventory items available for the selected branch.';
                                editWarningBox.style.display = 'block'; 
                            }
                            disableEditInventory();
                            return;
                        }

                        enableEditInventory();
                    }).catch(err => {
                        console.error('Failed to load inventory items', err);
                        if (editWarningBox) { 
                            editWarningBox.querySelector('span').textContent = 'Failed to load inventory items.';
                            editWarningBox.style.display = 'block'; 
                        }
                        editInventoryOptions = [];
                        disableEditInventory();
                    });
            } else {
                if (editWarningBox) { 
                    editWarningBox.querySelector('span').textContent = "Please select a branch before adding inventory items.";
                    editWarningBox.style.display = 'block'; 
                }
                editInventoryOptions = [];
                disableEditInventory();
            }
        });

        // Add new inventory item row
        if (editAddBtn) {
            editAddBtn.addEventListener("click", () => {
                const index = editInventoryContainer.children.length;
                const div = document.createElement("div");
                div.classList.add("inventory-item");
                div.innerHTML = `
                    <select name="inventory_items[${index}][inventory_id]" class="form-control inventory-dropdown">${buildOptionsHtml(editInventoryOptions)}</select>
                    <input type="number" step="0.01" name="inventory_items[${index}][quantity]" class="form-control" placeholder="Qty">
                    <input type="text" name="inventory_items[${index}][unit]" class="form-control" placeholder="Unit" readonly>
                    <button type="button" class="remove-item">×</button>
                `;
                editInventoryContainer.appendChild(div);
            });
        }

        // Remove inventory item row
        editInventoryContainer.addEventListener("click", (e) => {
            if (e.target.classList.contains("remove-item")) {
                e.target.parentElement.remove();
            }
        });

        // Auto-fill unit on select change
        editInventoryContainer.addEventListener("change", (e) => {
            if (e.target.classList.contains("inventory-dropdown")) {
                const unit = e.target.selectedOptions[0]?.dataset.unit || "";
                e.target.parentElement.querySelector("input[name*='[unit]']").value = unit;
            }
        });

        // Initialize state
        const evt = new Event('change'); 
        editBranchSelect.dispatchEvent(evt);
    }

    // Make functions globally available
    window.openAddModal = openAddModal;
    window.closeAddModal = closeAddModal;
    window.openEditModal = openEditModal;
    window.closeEditModal = closeEditModal;

    // Inventory management
    const branchSelect = document.getElementById("service_branch");
    const warningBox = document.getElementById("branch-warning");
    const addBtn = document.getElementById("add-inventory-item");
    const inventoryItemsContainer = document.getElementById("inventory-items");

    const fetchUrl = "{{ route('services.inventory-items') }}";
    let inventoryOptions = [];

    function buildOptionsHtml(items) {
        let html = '<option value="">Select Item (Optional)</option>';
        items.forEach(item => {
            const id = item.id ?? '';
            const unit = item.unit ?? '';
            const name = item.name ?? '';
            html += `<option value="${id}" data-unit="${unit}">${name} (${unit})</option>`;
        });
        return html;
    }

    function enableInventory() {
        addBtn.disabled = false;
        inventoryItemsContainer.querySelectorAll("select,input,button").forEach(el => el.disabled = false);
        inventoryItemsContainer.querySelectorAll(".inventory-dropdown").forEach(sel => sel.innerHTML = buildOptionsHtml(inventoryOptions));
    }

    function disableInventory() {
        addBtn.disabled = true;
        inventoryItemsContainer.querySelectorAll("select,input,button").forEach(el => el.disabled = true);
        inventoryItemsContainer.querySelectorAll(".inventory-dropdown").forEach(sel => sel.innerHTML = '<option value="">Select Item (Optional)</option>');
    }

    if (branchSelect) {
        branchSelect.addEventListener("change", () => {
            const selected = branchSelect.value;
            if (selected) {
                if (warningBox) { 
                    warningBox.style.display = 'none'; 
                }
                
                fetch(fetchUrl + '?branch_id=' + encodeURIComponent(selected), { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } 
                })
                    .then(r => r.json())
                    .then(data => {
                        if (!data || (Array.isArray(data) && data.length === 0) || data.error) {
                            inventoryOptions = [];
                            if (warningBox) { 
                                warningBox.querySelector('span').textContent = 'No inventory items available for the selected branch.';
                                warningBox.style.display = 'block'; 
                            }
                            disableInventory();
                            return;
                        }

                        let items = data;
                        if (selected === 'all') {
                            items = Array.isArray(data) ? data.filter(i => !i.missing_branches || (Array.isArray(i.missing_branches) && i.missing_branches.length === 0)) : [];
                        }

                        inventoryOptions = Array.isArray(items) ? items : [];
                        if (inventoryOptions.length === 0) {
                            if (warningBox) { 
                                warningBox.querySelector('span').textContent = 'No inventory items available for the selected branch.';
                                warningBox.style.display = 'block'; 
                            }
                            disableInventory();
                            return;
                        }

                        enableInventory();
                    }).catch(err => {
                        console.error('Failed to load inventory items', err);
                        if (warningBox) { 
                            warningBox.querySelector('span').textContent = 'Failed to load inventory items.';
                            warningBox.style.display = 'block'; 
                        }
                        inventoryOptions = [];
                        disableInventory();
                    });
            } else {
                if (warningBox) { 
                    warningBox.querySelector('span').textContent = "Please select a branch before adding inventory items.";
                    warningBox.style.display = 'block'; 
                }
                inventoryOptions = [];
                disableInventory();
            }
        });
        
        // Initialize state
        const evt = new Event('change'); 
        branchSelect.dispatchEvent(evt);
    } else {
        disableInventory();
    }

    // Add new inventory item row
    addBtn.addEventListener("click", () => {
        const index = inventoryItemsContainer.children.length;
        const div = document.createElement("div");
        div.classList.add("inventory-item");
        div.innerHTML = `
            <select name="inventory_items[${index}][inventory_id]" class="form-control inventory-dropdown">${buildOptionsHtml(inventoryOptions)}</select>
            <input type="number" step="0.01" name="inventory_items[${index}][quantity]" class="form-control" placeholder="Qty">
            <input type="text" name="inventory_items[${index}][unit]" class="form-control" placeholder="Unit" readonly>
            <button type="button" class="remove-item">×</button>
        `;
        inventoryItemsContainer.appendChild(div);
    });

    // Remove inventory item row
    inventoryItemsContainer.addEventListener("click", (e) => {
        if (e.target.classList.contains("remove-item")) {
            e.target.parentElement.remove();
        }
    });

    // Auto-fill unit on select change
    inventoryItemsContainer.addEventListener("change", (e) => {
        if (e.target.classList.contains("inventory-dropdown")) {
            const unit = e.target.selectedOptions[0]?.dataset.unit || "";
            e.target.parentElement.querySelector("input[name*='[unit]']").value = unit;
        }
    });

    // Form submission loading states
    const serviceForm = document.getElementById('serviceForm');
    const saveBtn = document.getElementById('saveServiceBtn');

    if (serviceForm && saveBtn) {
        serviceForm.addEventListener('submit', function() {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
        });
    }

    // Edit form submission handling
    document.addEventListener('submit', function(e) {
        if (e.target.id === 'editServiceForm') {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const action = e.target.getAttribute('action');
            const submitBtn = document.getElementById('saveEditServiceBtn');
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
            }

                            fetch(action, {
                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: formData
            })
            .then(response => response.json())
                              .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
                }
                
                if (data.success) {
                    // Close modal
                    closeEditModal();

                    // Update the service row in-place
                    try {
                        const svc = data.service;
                        const row = document.querySelector(`tr[data-service-id="${svc.id}"]`);
                        if (row) {
                            // Update displayed fields
                            const nameEl = row.querySelector('.service-name');
                            const priceEl = row.querySelector('.service-price');
                            const descEl = row.querySelector('.service-description');
                            const branchEl = row.querySelector('.service-branch');
                            if (nameEl) nameEl.textContent = svc.name;
                            if (priceEl) priceEl.textContent = svc.price_formatted || ('₱' + (Number(svc.price) || 0).toFixed(2));
                            if (descEl) descEl.textContent = svc.description || 'N/A';
                            if (branchEl) branchEl.innerHTML = `<i class="bi bi-building"></i> ${svc.branch_name || 'N/A'}`;

                            // If branch changed, move row to the correct pane
                            const currentPane = row.closest('[id^="branch-"]');
                            const targetPane = document.getElementById('branch-' + svc.branch_id);
                            if (targetPane && currentPane && currentPane.id !== targetPane.id) {
                                // Remove row from current tbody and append to target tbody
                                const targetTbody = targetPane.querySelector('tbody');
                                if (targetTbody) {
                                    // detach the form's branch_tab hidden input if exists and reset to target branch id
                                    const deleteForm = row.querySelector('form.deleteServiceForm');
                                    if (deleteForm) {
                                        let input = deleteForm.querySelector('input[name="branch_tab"]');
                                        if (!input) {
                                            input = document.createElement('input');
                                            input.type = 'hidden';
                                            input.name = 'branch_tab';
                                            deleteForm.appendChild(input);
                                        }
                                        input.value = svc.branch_id;
                                    }

                                    // move the row
                                    targetTbody.appendChild(row);
                                }
                            }
                        }
                    } catch (err) {
                        console.error('Failed to update row in-place', err);
                        // fallback to reload if something unexpected happened
                        setTimeout(() => { window.location.reload(); }, 800);
                        return;
                    }

                    // Show success message via unified flash helper
                    showFlash('success', data.message || 'Service updated successfully!');
                } else if (data.errors) {
                    // Show validation errors
                    const errorHtml = Object.values(data.errors).flat().map(error => 
                        `<div class="error-message"><i class="bi bi-exclamation-circle"></i> ${error}</div>`
                    ).join('');
                    
                    const modalBody = document.getElementById('editServiceModalBody');
                    const existingErrors = modalBody.querySelectorAll('.error-message');
                    existingErrors.forEach(error => error.remove());
                    
                                      modalBody.insertAdjacentHTML('afterbegin', errorHtml);
                                  } else {
                                      alert(data.message || 'Update failed');
                                  }
            })
            .catch(error => {
                console.error('Error:', error);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
                }
                alert('An error occurred while updating the service.');
            });
        }
    });

    // Auto-remove success alerts
    // Helper to show the unified flash popup for AJAX or client-side messages
    function showFlash(type, message) {
        // Try to reuse the global flash element from layout
        const globalFlash = document.getElementById('flash-message');
        if (globalFlash) {
            // adjust class
            globalFlash.className = 'flash-popup flash-' + (type === 'error' ? 'error' : (type === 'info' ? 'info' : 'success')) + ' show';
            const content = globalFlash.querySelector('.flash-content');
            if (content) content.innerHTML = message;
            // reset auto-hide
            // remove any existing timer by cloning the node
            const clone = globalFlash.cloneNode(true);
            globalFlash.parentNode.replaceChild(clone, globalFlash);
            // reattach close handler
            const btn = clone.querySelector('.flash-close');
            if (btn) btn.addEventListener('click', () => clone.classList.remove('show'));
            setTimeout(() => clone.classList.remove('show'), 4500);
            return;
        }

        // Fallback: create a temporary popup element matching the layout styles
        const tmp = document.createElement('div');
        tmp.className = 'flash-popup flash-' + (type === 'error' ? 'error' : (type === 'info' ? 'info' : 'success')) + ' show';
        tmp.style.position = 'fixed';
        tmp.style.right = '24px';
        tmp.style.top = '90px';
        tmp.style.zIndex = '1100';
        tmp.style.minWidth = '260px';
        tmp.style.maxWidth = '420px';
        tmp.style.borderRadius = '12px';
        tmp.style.color = '#fff';
        tmp.style.padding = '12px 14px';
        tmp.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
        tmp.innerHTML = `<div class="flash-body"><div class="flash-content">${message}</div><button class="flash-close" aria-label="Close">&times;</button></div>`;
        document.body.appendChild(tmp);
        const closeBtn = tmp.querySelector('.flash-close');
        if (closeBtn) closeBtn.addEventListener('click', () => tmp.remove());
        setTimeout(() => tmp.classList.remove('show'), 4500);
        setTimeout(() => tmp.remove(), 4800);
    }
});
</script>
@endsection
