@extends('layouts.app')

@section('title', 'Laundry Dashboard')

@section('content')
<style>
    .dashboard-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2.5rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 1.5rem 1.5rem;
        box-shadow: 0 0.5rem 2rem rgba(102, 126, 234, 0.3);
    }

    .dashboard-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        text-shadow: 0 0.125rem 0.625rem rgba(0, 0, 0, 0.2);
    }

    .dashboard-header p {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 0 1.5rem;
    }

    /* admin-metrics will force three equal columns like the primary metrics */
    .admin-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 0 1.5rem;
    }

    .metric-card {
        background: white;
        border-radius: 1.25rem;
        padding: 2rem;
        box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.1);
        border: 0.0625rem solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(1.25rem);
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 0.375rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .metric-card:hover {
        transform: translateY(-0.5rem);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.15);
    }

    .metric-card.blue::before { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    .metric-card.green::before { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .metric-card.orange::before { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .metric-card.teal::before { background: linear-gradient(135deg, #0ea5a4 0%, #0891b2 100%); }
    .metric-card.purple::before { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }

    .metric-header {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .metric-icon {
        width: 4rem;
        height: 4rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: white;
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2);
    }

    .metric-icon.blue { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    .metric-icon.green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .metric-icon.orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .metric-icon.teal { background: linear-gradient(135deg, #0ea5a4 0%, #0891b2 100%); }
    .metric-icon.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }

    .metric-content {
        flex: 1;
    }

    .metric-value {
        font-size: 3rem;
        font-weight: 800;
        color: #1a202c;
        line-height: 1;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #1a202c 0%, #4a5568 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .metric-label {
        font-size: 1rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.0625rem;
    }

    .metric-date {
        font-size: 0.9rem;
        color: #94a3b8;
        font-weight: 500;
        margin-top: 0.75rem;
    }

    .metric-trend {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.9rem;
        font-weight: 700;
        padding: 0.5rem 1rem;
        border-radius: 1.5rem;
        margin-top: 0.75rem;
        width: fit-content;
    }

    .metric-trend.positive {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        border: 1px solid #86efac;
    }

    .metric-trend.negative {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .cards-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 0 1.5rem;
    }

    .modern-card {
        background: white;
        border-radius: 1.25rem;
        box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.1);
        border: 0.0625rem solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(1.25rem);
    }

    .modern-card:hover {
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
    }

    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 0.0625rem solid #e2e8f0;
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .card-title i {
        font-size: 1.5rem;
    }

    .card-body {
        padding: 2rem;
    }

    .btn-low-inventory {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-low-inventory:hover {
        transform: translateY(-0.125rem);
        box-shadow: 0 0.5rem 1.5rem rgba(239, 68, 68, 0.4);
        color: white;
        text-decoration: none;
    }

    .low-inventory-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .low-inventory-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 0;
        border-bottom: 0.0625rem solid #f1f5f9;
    }

    .low-inventory-list li:last-child {
        border-bottom: none;
    }

    .item-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .item-icon {
        width: 3rem;
        height: 3rem;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d97706;
        font-size: 1.25rem;
        box-shadow: 0 0.25rem 0.75rem rgba(217, 119, 6, 0.2);
    }

    .item-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.25rem;
    }

    .qty-pill {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.8rem;
        font-weight: 700;
        border: 0.0625rem solid #fca5a5;
    }

    .item-branch {
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .progress-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .progress {
        width: 8.75rem;
        height: 0.625rem;
        background: #f1f5f9;
        border-radius: 0.375rem;
        overflow: hidden;
        position: relative;
        box-shadow: inset 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1);
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border-radius: 0.375rem;
        transition: width 0.4s ease;
        box-shadow: 0 0.125rem 0.5rem rgba(239, 68, 68, 0.3);
    }

    .progress-label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #64748b;
        min-width: 2.5rem;
    }

    .low-empty {
        text-align: center;
        padding: 3.75rem 1.25rem;
        color: #64748b;
    }

    .low-empty .fw-semibold {
        font-size: 1.3rem;
        color: #10b981;
        margin-bottom: 0.75rem;
        font-weight: 700;
    }

    .modern-table {
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        border: 0.0625rem solid #f1f5f9;
        box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.05);
    }

    .modern-table table {
        margin: 0;
        width: 100%;
    }

    .modern-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .modern-table th {
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: #374151;
        border: none;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.0625rem;
    }

    .modern-table td {
        padding: 1.25rem 1.5rem;
        border: none;
        border-bottom: 0.0625rem solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .tx-avatar {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.625rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 0.25rem 0.75rem rgba(102, 126, 234, 0.3);
    }

    .order-id {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: #667eea;
        font-size: 1rem;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.0625rem;
    }

    .status-pending {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #d97706;
        border: 1px solid #fbbf24;
    }

    .status-finished {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        border: 1px solid #86efac;
    }

    .status-delivered {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .status-pickedup {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #3730a3;
        border: 1px solid #a5b4fc;
    }

    .status-canceled {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .btn-outline-primary {
        border: 0.125rem solid #667eea;
        color: #667eea;
        background: transparent;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .metrics-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
            padding: 0 1rem;
        }

        .admin-metrics {
            grid-template-columns: 1fr;
        }

        .metric-card {
            padding: 1.5rem;
        }

        .metric-value {
            font-size: 2.5rem;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .modern-table {
            overflow-x: auto;
        }

        .dashboard-header {
            padding: 2rem 0;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Metrics Grid -->
    <div class="metrics-grid">
        <div class="metric-card blue">
            <div class="metric-header">
                <div class="metric-icon blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="metric-content">
                    <div class="metric-value">{{ $customersToday }}</div>
                    <div class="metric-label">Customers Today</div>
                    </div>
                </div>
            <div class="metric-date">{{ \Carbon\Carbon::now()->format('M d, Y') }}</div>
        </div>

        <div class="metric-card green">
            <div class="metric-header">
                <div class="metric-icon green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="metric-content">
                    <div class="metric-value">{{ $completedTransactionsToday }}</div>
                    <div class="metric-label">Completed Orders</div>
                    </div>
                </div>
            <div class="metric-date">Today</div>
        </div>

        <div class="metric-card orange">
            <div class="metric-header">
                <div class="metric-icon orange">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div class="metric-content">
                    <div class="metric-value">{{ $pendingOrdersToday ?? 0 }}</div>
                    <div class="metric-label">Pending Orders</div>
                    </div>
                </div>
            <div class="metric-date">Open</div>
        </div>
        
        <!-- Total Branches -->
       
        @if (in_array($user->role, ['admin', 'admin_assistant']))
         <div class="metric-card teal">
            <div class="metric-header">
                <div class="metric-icon teal">
                    <i class="bi bi-building"></i>
                </div>
                <div class="metric-content">
                    <div class="metric-value">{{ $branchCount ?? 0 }}</div>
                    <div class="metric-label">Total Branches</div>
                    </div>
                </div>
            <div class="metric-date">All Branches</div>
        </div>
            <!-- Admin metric cards inline (appear to the right of Total Branches on wide screens) -->
            <div class="metric-card purple">
                <div class="metric-header">
                    <div class="metric-icon purple">
                        <i class="bi bi-person-fill-gear"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-value">{{ $staffCount + $assistantAdminCount + $adminCount }}</div>
                        <div class="metric-label">Total Users</div>
                    </div>
                </div>
                <div class="metric-date">All roles</div>
            </div>

            <div class="metric-card green">
                <div class="metric-header">
                    <div class="metric-icon green">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-value">₱{{ number_format($totalRevenueToday ?? 0, 2) }}</div>
                        <div class="metric-label">Revenue Today</div>
                    </div>
                </div>
                @php
                    $today = $totalRevenueToday ?? 0;
                    $yesterday = $yesterdayRevenue ?? 0;
                    $change = $yesterday > 0 ? (($today - $yesterday) / $yesterday) * 100 : ($today > 0 ? 100 : 0);
                    $isUp = $change >= 0;
                @endphp
                <div class="metric-trend {{ $isUp ? 'positive' : 'negative' }}">
                    <i class="bi {{ $isUp ? 'bi-arrow-up' : 'bi-arrow-down' }}"></i>
                    {{ number_format(abs($change), 1) }}%
                </div>
                <div class="metric-date">vs yesterday (₱{{ number_format($yesterday, 2) }})</div>
            </div>
        @endif
    </div>

    <!-- Cards Grid -->
    <div class="cards-grid">
        <!-- Low Inventory Card -->
        <div class="modern-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                    Low Inventory (Supplies)
                </h3>
            @if ($lowItems->isNotEmpty())
                    <a href="{{ route('inventory.low') }}" class="btn-low-inventory">
                        <i class="bi bi-box-arrow-right me-1"></i> View All
                </a>
            @endif
        </div>
        <div class="card-body">
                @if ($lowItems->isNotEmpty())
                    <ul class="low-inventory-list">
                    @foreach ($lowItems->take(3) as $item)
                        @php $pct = min(round(($item->quantity / 5) * 100), 100); @endphp
                        <li>
                            <div class="item-row">
                                <div class="item-icon">
                                    <i class="bi bi-bucket-fill"></i>
                                </div>
                                <div>
                                        <div class="item-name">{{ $item->name }}</div>
                                        <div class="mt-1">
                                        <span class="qty-pill">{{ $item->quantity }} {{ $item->unit }}</span>
                                            <span class="item-branch">{{ $item->branch->name ?? 'Unknown Branch' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="progress-wrapper">
                                    <div class="progress">
                                        <div class="progress-bar" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <div class="progress-label">{{ $pct }}%</div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($lowItems->count() > 3)
                        <ul class="low-inventory-list d-none" id="allLowInventory">
                        @foreach ($lowItems->skip(3) as $item)
                            <li>
                                <div class="item-row">
                                    <div class="item-icon">
                                        <i class="bi bi-bucket-fill"></i>
                                    </div>
                                    <div>
                                            <div class="item-name">{{ $item->name }}</div>
                                            <div class="mt-1">
                                            <span class="qty-pill">{{ $item->quantity }} {{ $item->unit }}</span>
                                                <span class="item-branch">{{ $item->branch->name ?? 'Unknown Branch' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-wrapper">
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ min(($item->quantity / 5) * 100, 100) }}%;"></div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                        <div class="text-center mt-3">
                            <button class="btn-outline-primary" id="toggleLowInventory">View More</button>
                        </div>
                    @endif
                @else
                    <div class="low-empty">
                        <div class="fw-semibold">All Good</div>
                        <div class="small mt-1">No low inventory items at the moment.</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Transactions Card -->
        <div class="modern-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-clock-history text-primary"></i>
                    Recent Transactions Today
                </h3>
            </div>
            <div class="card-body">
                @php
                    $transactionsLimited = $recentTransactions->take(5);
                    $transactionsExtra = $recentTransactions->skip(5);
                @endphp

                @if ($recentTransactions->isNotEmpty())
                    <div class="modern-table">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactionsLimited as $transaction)
                                    <tr>
                                        <td class="order-id">#{{ $transaction->id }}</td>
                                        <td>
                                            <div style="display:flex;gap:.6rem;align-items:center">
                                                <div class="tx-avatar">{{ strtoupper(substr($transaction->customer_name ?? ($transaction->customer->name ?? 'U'),0,1)) }}</div>
                                                <div>
                                                    <div class="fw-medium">{{ $transaction->customer_name ?? ($transaction->customer->name ?? 'Unknown') }}</div>
                                                    <div class="small text-muted">{{ $transaction->customer_phone ?? '' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted small">{{ $transaction->serviceType->name }} • {{ $transaction->branch->name }}</td>
                                        <td class="text-end">₱{{ number_format($transaction->amount, 2) }}</td>
                                        <td>
                                            <span class="status-badge @switch($transaction->status) @case('Pending') status-pending @break @case('Finished') status-finished @break @case('Delivered') status-delivered @break @case('Picked Up') status-pickedup @break @case('Canceled') status-canceled @break @default status-default @endswitch">{{ $transaction->status }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $transaction->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach

                                @if ($transactionsExtra->isNotEmpty())
                                    @foreach ($transactionsExtra as $transaction)
                                        <tr class="d-none extra-transactions">
                                            <td class="order-id">#{{ $transaction->id }}</td>
                                            <td>
                                                <div style="display:flex;gap:.6rem;align-items:center">
                                                    <div class="tx-avatar">{{ strtoupper(substr($transaction->customer_name ?? ($transaction->customer->name ?? 'U'),0,1)) }}</div>
                                                    <div>
                                                        <div class="fw-medium">{{ $transaction->customer_name ?? ($transaction->customer->name ?? 'Unknown') }}</div>
                                                        <div class="small text-muted">{{ $transaction->customer_phone ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-muted small">{{ $transaction->serviceType->name }} • {{ $transaction->branch->name }}</td>
                                            <td class="text-end">₱{{ number_format($transaction->amount, 2) }}</td>
                                            <td>
                                                <span class="status-badge @switch($transaction->status) @case('Pending') status-pending @break @case('Finished') status-finished @break @case('Delivered') status-delivered @break @case('Picked Up') status-pickedup @break @case('Canceled') status-canceled @break @default status-default @endswitch">{{ $transaction->status }}</span>
                                            </td>
                                            <td class="text-nowrap">{{ $transaction->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <button class="btn-outline-primary" id="toggleTransactions">View More</button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3">No transactions recorded today.</p>
                @endif
            </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Low inventory toggle
    const toggleLowBtn = document.getElementById("toggleLowInventory");
    const allLow = document.getElementById("allLowInventory");
    if (toggleLowBtn && allLow) {
        toggleLowBtn.addEventListener('click', function () {
            allLow.classList.toggle('d-none');
            toggleLowBtn.textContent = allLow.classList.contains('d-none') ? 'View More' : 'View Less';
        });
    }

    // Transactions toggle
    const toggleTransactionsBtn = document.getElementById("toggleTransactions");
    if (toggleTransactionsBtn) {
        toggleTransactionsBtn.addEventListener('click', function () {
            document.querySelectorAll('.extra-transactions').forEach(el => el.classList.toggle('d-none'));
            const first = document.querySelector('.extra-transactions');
            toggleTransactionsBtn.textContent = first && first.classList.contains('d-none') ? 'View More' : 'View Less';
        });
    }
});
</script>
@endsection