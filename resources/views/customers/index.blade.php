@extends('layouts.app')

@section('title', 'Customer Management')

@section('content')
<style>
    .customers-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
    }

    .customers-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .customers-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .customers-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 8px 0;
        position: relative;
        z-index: 1;
    }

    .customers-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .new-customer {
        position: absolute;
        top: 32px;
        right: 32px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 1;
    }

    .new-customer:hover {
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

    .filter-form {
        background: white;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .filter-form .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .form-control {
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

    .btn-search, .btn-clear {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-search {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }

    .btn-clear {
        background: #f1f5f9;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-clear:hover {
        background: #e2e8f0;
        color: #475569;
        text-decoration: none;
    }

    .export-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding: 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .export-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
        color: white;
        text-decoration: none;
    }

    .customers-table {
        background: white;
        border-radius: 16px;
        overflow-x: auto;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
        position: relative;
    }

    .customers-table::after {
        content: '← Scroll horizontally to see more columns →';
        position: absolute;
        bottom: 8px;
        right: 16px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        opacity: 0.8;
        pointer-events: none;
    }

    @media (min-width: 1024px) {
        .customers-table::after {
            display: none;
        }
    }

    .customers-table table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        min-width: 1000px;
    }

    .customers-table th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px 16px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .customers-table th i {
        margin-right: 8px;
        color: #667eea;
    }

    .customers-table td {
        padding: 20px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .customers-table tbody tr {
        transition: all 0.3s ease;
    }

    .customers-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: scale(1.01);
    }

    .customer-avatar {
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
        margin-right: 12px;
    }

    .customer-info {
        display: flex;
        align-items: center;
    }

    .customer-name {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .customer-contact {
        font-size: 0.85rem;
        color: #6b7280;
    }

    .loyalty-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .transaction-count {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .view-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .no-customers {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .no-customers i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 20px;
    }

    .no-customers h3 {
        color: #374151;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .no-customers p {
        color: #6b7280;
        margin: 0;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 24px;
    }

    .pagination a, .pagination span {
        padding: 12px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .pagination a {
        color: #667eea;
        background: white;
        border-color: #e2e8f0;
    }

    .pagination a:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .pagination .active span {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }

    .pagination .disabled span {
        color: #9ca3af;
        background: #f3f4f6;
        border-color: #e5e7eb;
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

    .customer-detail {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        padding: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .customer-detail-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
    }

    .customer-detail-info h4 {
        margin: 0 0 8px 0;
        color: #1f2937;
        font-weight: 700;
    }

    .customer-detail-info p {
        margin: 0;
        color: #6b7280;
        font-size: 0.9rem;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .detail-item {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .detail-item h6 {
        margin: 0 0 12px 0;
        color: #374151;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-item p {
        margin: 0;
        color: #6b7280;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .customers-container {
            padding: 16px;
        }

        .customers-header {
            padding: 24px;
            text-align: center;
        }

        .customers-header h1 {
            font-size: 2rem;
        }

        .new-customer {
            position: static;
            margin-top: 16px;
            justify-content: center;
        }

        .filter-form .form-row {
            grid-template-columns: 1fr;
        }

        .customers-table {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .customers-table table {
            min-width: 900px;
        }

        .customers-table th,
        .customers-table td {
            padding: 12px 8px;
            font-size: 0.85rem;
        }

        .customers-table th {
            font-size: 0.8rem;
        }

        .customer-avatar {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
            margin-right: 8px;
        }

        .customer-name {
            font-size: 0.9rem;
        }

        .customer-contact {
            font-size: 0.75rem;
        }

        .loyalty-badge,
        .transaction-count {
            padding: 4px 8px;
            font-size: 0.75rem;
        }

        .view-btn {
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        .modal-content {
            width: 95%;
            margin: 20px;
        }

        .export-section {
            flex-direction: column;
            gap: 16px;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .customers-table table {
            min-width: 800px;
        }

        .customers-table th,
        .customers-table td {
            padding: 8px 6px;
            font-size: 0.8rem;
        }

        .customers-table th {
            font-size: 0.75rem;
        }

        .customer-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
            margin-right: 6px;
        }

        .customer-name {
            font-size: 0.85rem;
        }

        .customer-contact {
            font-size: 0.7rem;
        }

        .loyalty-badge,
        .transaction-count {
            padding: 3px 6px;
            font-size: 0.7rem;
        }

        .view-btn {
            padding: 4px 8px;
            font-size: 0.75rem;
        }
    }
</style>

<div class="customers-container">
    <div class="customers-header">
        <h1><i class="bi bi-people"></i> Customer Management</h1>
        <p>Manage customer records, loyalty points, and transaction history</p>
        
            @if(auth()->user()->role === 'admin')
                @if(Route::has('customers.create'))
                <a href="{{ route('customers.create') }}" class="new-customer">
                    <i class="bi bi-plus-circle-fill"></i> New Customer
                </a>
                @endif
            @endif
        </div>

        @foreach (['success', 'error'] as $msg)
            @if (session($msg))
            <div class="alert-message alert-{{ $msg === 'success' ? 'success' : 'error' }}">
                <i class="bi bi-{{ $msg === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' }}"></i>
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

    <form method="GET" action="{{ route('customers.index') }}" class="filter-form">
        <div class="form-row">
            <div class="form-group">
                <label><i class="bi bi-calendar"></i> From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            
            <div class="form-group">
                <label><i class="bi bi-calendar"></i> To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

                @if(auth()->user()->role === 'admin')
                <div class="form-group">
                    <label><i class="bi bi-building"></i> Branch</label>
                    <select name="branch_id" class="form-control">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                </div>
                @endif

            <div class="form-group">
                <label><i class="bi bi-search"></i> Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name, phone, or email" value="{{ $search ?? '' }}">
            </div>

            <div class="form-group">
                <button type="submit" class="btn-search">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
                <a href="{{ route('customers.index') }}" class="btn-clear">
                    <i class="bi bi-arrow-clockwise"></i> Clear
                </a>
            </div>
            </div>
        </form>

        @if ($customers->isNotEmpty())
        <div class="export-section">
            <div>
                <h4 style="margin: 0; color: #374151; font-weight: 600;">
                    <i class="bi bi-people"></i> {{ $customers->total() }} Customer{{ $customers->total() !== 1 ? 's' : '' }} Found
                </h4>
            </div>
            <button class="export-btn" onclick="exportToExcel()">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </button>
            </div>

        <div class="customers-table">
            <table>
                    <thead>
                        <tr>
                        <th><i class="bi bi-hash"></i> #</th>
                        <th><i class="bi bi-person"></i> Customer</th>
                        <th><i class="bi bi-telephone"></i> Phone</th>
                        <th><i class="bi bi-envelope"></i> Email</th>
                        <th><i class="bi bi-geo-alt"></i> Address</th>
                        <th><i class="bi bi-gear"></i> Preferences</th>
                        <th><i class="bi bi-star"></i> Loyalty Points</th>
                        <th><i class="bi bi-receipt"></i> Transactions</th>
                        <th><i class="bi bi-calendar"></i> Date</th>
                        <th><i class="bi bi-eye"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                            <td><strong>{{ $customer->id }}</strong></td>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="customer-name">{{ $customer->name }}</div>
                                        <div class="customer-contact">{{ $customer->gmail ?? 'No email' }}</div>
                                    </div>
                                </div>
                            </td>
                                <td>{{ $customer->phone ?? 'N/A' }}</td>
                                <td>{{ $customer->gmail ?? 'N/A' }}</td>
                                <td>{{ $customer->address ?? 'N/A' }}</td>
                                <td>{{ data_get($customer, 'preferences.detergent_type', 'N/A') }}</td>
                            <td>
                                <span class="loyalty-badge">
                                    <i class="bi bi-star-fill"></i> {{ $customer->loyalty_points }}
                                </span>
                            </td>
                            <td>
                                <span class="transaction-count">
                                    <i class="bi bi-receipt"></i> {{ $customer->transactions_count }}
                                </span>
                            </td>
                                <td>{{ optional($customer->created_at)->format('M d, Y') }}</td>
                                <td>
                                    @if(Route::has('customers.show'))
                                    <a href="{{ route('customers.show', $customer) }}" class="view-btn">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    @else
                                    <button class="view-btn" onclick="viewCustomer({{ $customer->id }})">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        <div class="pagination">
                {{ $customers->appends(request()->except('page'))->links('vendor.pagination.custom') }}
            </div>
        @else
        <div class="no-customers">
            <i class="bi bi-people"></i>
            <h3>No Customers Found</h3>
            <p>No customers match your current search criteria.</p>
            <p>Try adjusting your filters or add a new customer to get started.</p>
            </div>
        @endif
    </div>
</div>

<!-- Customer Details Modal -->
<div id="customerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5><i class="bi bi-person"></i> Customer Details</h5>
            <button type="button" class="modal-close" onclick="closeCustomerModal()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        <div class="modal-body" id="customerModalBody">
            <div class="customer-detail">
                <div class="customer-detail-avatar" id="modalCustomerAvatar">
                    C
                </div>
                <div class="customer-detail-info">
                    <h4 id="modalCustomerName">Customer Name</h4>
                    <p id="modalCustomerContact">Contact Information</p>
                </div>
            </div>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <h6><i class="bi bi-hash"></i> Customer ID</h6>
                    <p id="modalCustomerId">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-telephone"></i> Phone Number</h6>
                    <p id="modalCustomerPhone">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-envelope"></i> Email Address</h6>
                    <p id="modalCustomerEmail">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-geo-alt"></i> Address</h6>
                    <p id="modalCustomerAddress">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-gear"></i> Preferences</h6>
                    <p id="modalCustomerPreferences">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-star"></i> Loyalty Points</h6>
                    <p id="modalCustomerLoyalty">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-receipt"></i> Total Transactions</h6>
                    <p id="modalCustomerTransactions">-</p>
                </div>
                
                <div class="detail-item">
                    <h6><i class="bi bi-calendar"></i> Member Since</h6>
                    <p id="modalCustomerDate">-</p>
            </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Export to Excel functionality
    window.exportToExcel = function() {
        const url = new URL(window.location);
        url.searchParams.set('export', 'excel');
        window.location.href = url.toString();
    };

    // View customer details modal
    window.viewCustomer = function(customerId) {
        // This would typically fetch customer details via AJAX
        // For now, we'll show a placeholder modal
        const modal = document.getElementById('customerModal');
        const modalBody = document.getElementById('customerModalBody');
        
        // Show loading state
        modalBody.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <div style="width: 40px; height: 40px; border: 4px solid #e2e8f0; border-top: 4px solid #667eea; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px;"></div>
                <p style="color: #6b7280; margin: 0;">Loading customer details...</p>
            </div>
            <style>
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
            </style>
        `;
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Simulate loading delay (replace with actual AJAX call)
        setTimeout(() => {
            // This would be replaced with actual customer data from AJAX
            const customerData = {
                id: customerId,
                name: 'Sample Customer',
                phone: '+1234567890',
                email: 'customer@example.com',
                address: '123 Main St, City, State',
                preferences: 'Regular Detergent',
                loyalty_points: 150,
                transactions_count: 5,
                created_at: '2024-01-15'
            };
            
            populateCustomerModal(customerData);
        }, 1000);
    };

    // Populate customer modal with data
    function populateCustomerModal(customer) {
        document.getElementById('modalCustomerAvatar').textContent = customer.name.charAt(0).toUpperCase();
        document.getElementById('modalCustomerName').textContent = customer.name;
        document.getElementById('modalCustomerContact').textContent = customer.email || customer.phone || 'No contact info';
        document.getElementById('modalCustomerId').textContent = customer.id;
        document.getElementById('modalCustomerPhone').textContent = customer.phone || 'N/A';
        document.getElementById('modalCustomerEmail').textContent = customer.email || 'N/A';
        document.getElementById('modalCustomerAddress').textContent = customer.address || 'N/A';
        document.getElementById('modalCustomerPreferences').textContent = customer.preferences || 'N/A';
        document.getElementById('modalCustomerLoyalty').textContent = customer.loyalty_points || '0';
        document.getElementById('modalCustomerTransactions').textContent = customer.transactions_count || '0';
        document.getElementById('modalCustomerDate').textContent = customer.created_at ? new Date(customer.created_at).toLocaleDateString() : 'N/A';
    }

    // Close customer modal
    window.closeCustomerModal = function() {
        const modal = document.getElementById('customerModal');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    };

    // Close modal when clicking outside
    document.getElementById('customerModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCustomerModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCustomerModal();
        }
    });

    // Form submission loading states
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
                submitBtn.disabled = true;
            }
        });
    });
});
</script>
@endsection

