@extends('layouts.app')

@section('title', 'Customer Profile')
@section('content')
<style>
    .customer-profile-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
    }

    .customer-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .customer-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .customer-profile-info {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 32px;
        position: relative;
        z-index: 1;
    }

    .customer-avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 3px solid rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .customer-info {
        flex: 1;
    }

    .customer-name {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .customer-contact {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .customer-contact i {
        font-size: 1rem;
    }

    .customer-metrics {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 24px;
        position: relative;
        z-index: 1;
    }

    .metric-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 24px;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .metric-card:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-4px);
    }

    .metric-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 8px 0;
        color: white;
    }

    .metric-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-buttons {
        display: flex;
        gap: 16px;
        margin-top: 24px;
        position: relative;
        z-index: 1;
    }

    .action-btn {
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        backdrop-filter: blur(10px);
    }

    .action-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        color: white;
        text-decoration: none;
    }

    .action-btn.print {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .action-btn.back {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        border-color: rgba(107, 114, 128, 0.3);
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .content-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .content-card h3 {
        color: #1f2937;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .content-card h3 i {
        color: #667eea;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-value {
        color: #6b7280;
        text-align: right;
    }

    .points-form {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
        border-left: 4px solid #667eea;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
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
        font-size: 0.9rem;
    }

    .form-control {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-primary, .btn-success, .btn-danger {
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);
    }

    .history-section {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
    }

    .history-section h3 {
        color: #1f2937;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .history-section h3 i {
        color: #667eea;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .history-table th {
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

    .history-table th i {
        margin-right: 8px;
        color: #667eea;
    }

    .history-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .history-table tbody tr {
        transition: all 0.3s ease;
    }

    .history-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .status-completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .status-pending {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .status-processing {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }

    .type-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .type-awarded {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .type-redeemed {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .no-data {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
    }

    .no-data i {
        font-size: 3rem;
        color: #d1d5db;
        margin-bottom: 16px;
    }

    .no-data h4 {
        color: #374151;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .no-data p {
        margin: 0;
        font-size: 0.9rem;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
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

    @media (max-width: 768px) {
        .customer-profile-container {
            padding: 16px;
        }

        .customer-header {
            padding: 24px;
        }

        .customer-profile-info {
            flex-direction: column;
            text-align: center;
            gap: 16px;
        }

        .customer-name {
            font-size: 2rem;
        }

        .customer-metrics {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 12px;
        }

        .content-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .history-table {
            overflow-x: auto;
        }

        .history-table table {
            min-width: 600px;
        }
    }
</style>

<div class="customer-profile-container">
    <div class="customer-header">
        <div class="customer-profile-info">
            <div class="customer-avatar-large">
                    {{ strtoupper(
                        collect(explode(' ', trim($customer->name)))->map(function($p){ return substr($p,0,1); })->join('')
                    ) }}
                </div>
            <div class="customer-info">
                <h1 class="customer-name">{{ $customer->name }}</h1>
                <p class="customer-contact">
                    @if($customer->phone)
                        <span><i class="bi bi-telephone"></i> {{ $customer->phone }}</span>
                    @endif
                    @if($customer->address)
                        <span><i class="bi bi-geo-alt"></i> {{ $customer->address }}</span>
                    @endif
                </p>
                </div>
            </div>

            @php
                $totalSpent = $transactions->sum('amount');
                $visits = $transactions->count();
                $lastVisit = optional($transactions->first())->created_at;
            @endphp

        <div class="customer-metrics">
            <div class="metric-card">
                <div class="metric-value">₱{{ number_format($totalSpent,2) }}</div>
                <div class="metric-label">Total Spent</div>
                </div>
            <div class="metric-card">
                <div class="metric-value">{{ $visits }}</div>
                <div class="metric-label">Visits</div>
                </div>
            <div class="metric-card">
                <div class="metric-value">{{ $customer->loyalty_points }}</div>
                <div class="metric-label">Loyalty Points</div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('customers.print-loyalty', $customer) }}" class="action-btn print">
                <i class="bi bi-printer"></i> Print Card
            </a>
            <a href="{{ route('customers.index') }}" class="action-btn back">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="content-grid">
        <div class="content-card">
            <h3><i class="bi bi-person"></i> Customer Details</h3>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-hash"></i> Name</span>
                <span class="detail-value">{{ $customer->name }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-telephone"></i> Phone</span>
                <span class="detail-value">{{ $customer->phone ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-envelope"></i> Email</span>
                <span class="detail-value">{{ $customer->gmail ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-geo-alt"></i> Address</span>
                <span class="detail-value">{{ $customer->address ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-gear"></i> Detergent Preference</span>
                <span class="detail-value">{{ $customer->preferences['detergent_type'] ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label"><i class="bi bi-calendar"></i> Last Visit</span>
                <span class="detail-value">{{ $lastVisit ? $lastVisit->format('M d, Y') : '—' }}</span>
            </div>

            <div class="points-form">
                <h4 style="margin: 0 0 16px 0; color: #374151; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-star"></i> Loyalty Points Management
                </h4>
                
                <form action="{{ route('customers.award-points', $customer) }}" method="POST" style="margin-bottom: 16px;">
                        @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label>Points to Award</label>
                            <input type="number" name="points" class="form-control" placeholder="Enter points" min="1" required>
                        </div>
                        <button type="submit" class="btn-success">
                            <i class="bi bi-plus-circle"></i> Award
                        </button>
                    </div>
                    </form>

                    <form action="{{ route('customers.redeem-points', $customer) }}" method="POST">
                        @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label>Points to Redeem</label>
                            <input type="number" name="points" class="form-control" placeholder="Enter points" min="1" max="{{ $customer->loyalty_points }}" required>
                        </div>
                        <button type="submit" class="btn-danger">
                            <i class="bi bi-dash-circle"></i> Redeem
                        </button>
                    </div>
                    </form>
                </div>
            </div>

        <div class="content-card">
            <h3><i class="bi bi-gear"></i> Actions & Management</h3>
            
            <div style="margin-bottom: 20px;">
                <p style="color: #6b7280; margin: 0 0 16px 0; font-size: 0.9rem;">
                    Manage customer profile, edit details, or perform administrative actions.
                </p>
                
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn-primary">
                        <i class="bi bi-pencil"></i> Edit Profile
                    </a>
                    
                    <button onclick="confirmDelete()" class="btn-danger">
                        <i class="bi bi-trash"></i> Delete Customer
                    </button>
                    
                    <form id="delete-customer-form" action="{{ route('customers.destroy', $customer) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="history-section">
        <h3><i class="bi bi-receipt"></i> Order History</h3>

            @if ($transactions->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="history-table">
                        <thead>
                            <tr>
                            <th><i class="bi bi-calendar"></i> Date</th>
                            <th><i class="bi bi-building"></i> Branch</th>
                            <th><i class="bi bi-gear"></i> Service</th>
                            <th><i class="bi bi-currency-dollar"></i> Amount</th>
                            <th><i class="bi bi-chat-text"></i> Description</th>
                            <th><i class="bi bi-check-circle"></i> Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('M d, Y') }}</td>
                                    <td>{{ $transaction->branch->name ?? 'Unknown' }}</td>
                                    <td>{{ $transaction->serviceType->name ?? 'Unknown' }}</td>
                                <td><strong>₱{{ number_format($transaction->amount, 2) }}</strong></td>
                                    <td>{{ $transaction->customer->description ?? '—' }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($transaction->status) }}">
                                        <i class="bi bi-{{ $transaction->status === 'completed' ? 'check-circle' : ($transaction->status === 'pending' ? 'clock' : 'gear') }}"></i>
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            
            <div class="pagination">
                {{ $transactions->links() }}
            </div>
            @else
            <div class="no-data">
                <i class="bi bi-receipt"></i>
                <h4>No Orders Yet</h4>
                <p>This customer hasn't made any orders yet.</p>
                </div>
            @endif
    </div>

    <div class="history-section">
        <h3><i class="bi bi-star"></i> Loyalty Points History</h3>

            @if ($customer->loyaltyPointHistories->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="history-table">
                        <thead>
                            <tr>
                            <th><i class="bi bi-calendar"></i> Date</th>
                            <th><i class="bi bi-tag"></i> Type</th>
                            <th><i class="bi bi-star"></i> Points</th>
                            <th><i class="bi bi-person"></i> Processed By</th>
                            <th><i class="bi bi-chat-text"></i> Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customer->loyaltyPointHistories as $history)
                                <tr>
                                    <td>{{ $history->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <span class="type-badge type-{{ $history->type }}">
                                        <i class="bi bi-{{ $history->type === 'award' ? 'plus-circle' : 'dash-circle' }}"></i>
                                        {{ $history->type === 'award' ? 'Awarded' : 'Redeemed' }}
                                    </span>
                                </td>
                                <td><strong>{{ $history->points }}</strong></td>
                                    <td>{{ $history->user->name ?? 'System' }}</td>
                                    <td>{{ $history->note ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
            <div class="no-data">
                <i class="bi bi-star"></i>
                <h4>No Loyalty History</h4>
                <p>No loyalty points transactions found for this customer.</p>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete function
    window.confirmDelete = function() {
        if (confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
            document.getElementById('delete-customer-form').submit();
        }
    };

    // Form submission loading states
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
                submitBtn.disabled = true;
                
                // Re-enable after 3 seconds as fallback
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });
    });

    // Input validation for points forms
    const pointsInputs = document.querySelectorAll('input[name="points"]');
    pointsInputs.forEach(input => {
        input.addEventListener('input', function() {
            const value = parseInt(this.value);
            const max = parseInt(this.getAttribute('max'));
            
            if (this.name === 'points' && this.closest('form').action.includes('redeem')) {
                if (value > max) {
                    this.value = max;
                    alert(`Maximum redeemable points: ${max}`);
                }
            }
            
            if (value < 1) {
                this.value = 1;
            }
        });
    });

    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading animation for page transitions
    const actionButtons = document.querySelectorAll('.action-btn');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.href && !this.href.includes('#')) {
                this.style.opacity = '0.7';
                this.innerHTML = '<i class="bi bi-hourglass-split"></i> Loading...';
            }
        });
    });
});
</script>
@endsection
