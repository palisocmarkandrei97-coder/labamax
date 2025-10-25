@extends('layouts.app')

@section('title', 'Daily Submission Details')

@section('content')
<style>
    .submission-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .submission-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .submission-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .submission-header .submission-info {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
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

    .metric-card.transactions {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }

    .metric-card.revenue {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .metric-card.inventory {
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

    .action-buttons {
        display: flex;
        gap: 12px;
        margin-bottom: 32px;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
    }

    .action-btn.print {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }

    .action-btn.back {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .action-btn.edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .submission-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .section {
        padding: 32px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section:last-child {
        border-bottom: none;
    }

    .section h2 {
        color: #1a202c;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 3px solid #667eea;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section h2::before {
        content: '';
        width: 4px;
        height: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .info-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .info-card h4 {
        color: #374151;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #64748b;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .info-value {
        color: #1a202c;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .staff-info {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .staff-avatar {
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

    .staff-details h4 {
        margin: 0;
        font-weight: 600;
        color: #1a202c;
        font-size: 1.1rem;
    }

    .staff-details p {
        margin: 0;
        color: #64748b;
        font-size: 0.9rem;
    }

    .professional-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .professional-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .professional-table th {
        padding: 16px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .professional-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
    }

    .professional-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .professional-table tfoot th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #64748b;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border: 2px dashed #e2e8f0;
    }

    .no-data i {
        font-size: 3rem;
        color: #cbd5e0;
        margin-bottom: 16px;
    }

    .comment-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 24px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .comment-section h4 {
        color: #374151;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .comment-content {
        color: #1a202c;
        line-height: 1.6;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .submission-container {
            padding: 16px;
        }

        .submission-header {
            padding: 24px;
        }

        .submission-header h1 {
            font-size: 2rem;
        }

        .metrics-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .staff-info {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="submission-container">
    <!-- Submission Header -->
    <div class="submission-header">
            <h1>Daily Submission #{{ $dailySubmission->id }}</h1>
        <div class="submission-info">
            <i class="bi bi-building"></i> {{ $dailySubmission->branch->name ?? 'Unknown Branch' }} •
            <i class="bi bi-calendar"></i> {{ ($dailySubmission->submitted_at instanceof \Carbon\Carbon)
                    ? $dailySubmission->submitted_at->format('M d, Y')
                    : \Carbon\Carbon::parse($dailySubmission->submitted_at)->format('M d, Y') }}
            </div>
    </div>

    <!-- Metrics Grid -->
    <div class="metrics-grid">
        <div class="metric-card transactions">
            <h3><i class="bi bi-list-ul"></i> Transactions</h3>
            <div class="value">{{ $transactionCount ?? 0 }}</div>
            <div class="description">Count of transactions for this date</div>
        </div>

        <div class="metric-card revenue">
            <h3><i class="bi bi-currency-dollar"></i> Total Revenue</h3>
            <div class="value">₱{{ number_format($totalRevenue ?? 0, 2) }}</div>
            <div class="description">Includes additional services</div>
            <div class="additional-info">Transactions: {{ $transactionCount ?? 0 }}</div>
        </div>

        <div class="metric-card inventory">
            <h3><i class="bi bi-box-seam"></i> Inventory Sales</h3>
            <div class="value">₱{{ number_format($totalInventorySales ?? 0, 2) }}</div>
            <div class="description">Sum of used inventory subtotals</div>
            <div class="additional-info">Items: {{ isset($inventorySales) ? $inventorySales->count() : 0 }}</div>
                    </div>
                </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <button onclick="window.print()" class="action-btn print">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="{{ route('daily-submissions.index') }}" onclick="event.preventDefault(); if (document.referrer) { history.back(); } else { window.location='{{ route('daily-submissions.index') }}'; }" class="action-btn back">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        @if(Route::has('daily-submissions.edit'))
            <a href="{{ route('daily-submissions.edit', $dailySubmission) }}" class="action-btn edit">
                <i class="bi bi-pencil"></i> Edit
            </a>
        @endif
                </div>

    <!-- Submission Details -->
    <div class="submission-wrapper">
        <!-- General Information Section -->
        <div class="section">
            <h2><i class="bi bi-info-circle"></i> General Information</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h4><i class="bi bi-person-circle"></i> Staff Information</h4>
                    <div class="staff-info">
                        <div class="staff-avatar">
                            {{ strtoupper(substr($dailySubmission->staff->name ?? 'U',0,1)) }}
                    </div>
                        <div class="staff-details">
                            <h4>{{ $dailySubmission->staff->name ?? 'Unknown' }}</h4>
                            <p>{{ $dailySubmission->staff->email ?? '' }}</p>
                </div>
            </div>
        </div>

                <div class="info-card">
                    <h4><i class="bi bi-receipt"></i> Receipt Information</h4>
                    <div class="info-item">
                        <span class="info-label">Receipt Start:</span>
                        <span class="info-value">{{ $dailySubmission->data['general_information']['receipt_start'] ?? 'N/A' }}</span>
        </div>
                    <div class="info-item">
                        <span class="info-label">Receipt End:</span>
                        <span class="info-value">{{ $dailySubmission->data['general_information']['receipt_end'] ?? 'N/A' }}</span>
    </div>
                    <div class="info-item">
                        <span class="info-label">Staff On-Duty:</span>
                        <span class="info-value">{{ $dailySubmission->data['general_information']['staff_on_duty'] ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="info-card">
                    <h4><i class="bi bi-cash-stack"></i> Cash Drawer</h4>
                    <div class="info-item">
                        <span class="info-label">Cash Drawer Start:</span>
                        <span class="info-value">₱{{ number_format($dailySubmission->data['general_information']['cash_drawer_start'] ?? 0, 2) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cash Drawer End:</span>
                        <span class="info-value">₱{{ number_format($dailySubmission->data['general_information']['cash_drawer_end'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expenses & Discounts Section -->
        <div class="section">
            <h2><i class="bi bi-calculator"></i> Expenses & Discounts</h2>
                @if (!empty($dailySubmission->data['expenses']))
                    @php $totalExpenses = collect($dailySubmission->data['expenses'])->sum('amount'); @endphp
                <table class="professional-table">
                        <thead>
                            <tr>
                            <th><i class="bi bi-list"></i> Details</th>
                            <th><i class="bi bi-currency-dollar"></i> Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dailySubmission->data['expenses'] as $expense)
                                <tr>
                                    <td>{{ $expense['details'] }}</td>
                                    <td>₱{{ number_format($expense['amount'], 2) }}</td>
                                </tr>
                            @endforeach
                    </tbody>
                    <tfoot>
                            <tr>
                            <th><i class="bi bi-calculator"></i> Total</th>
                            <th>₱{{ number_format($totalExpenses, 2) }}</th>
                            </tr>
                    </tfoot>
                    </table>
                @else
                <div class="no-data">
                    <i class="bi bi-inbox"></i>
                    <h4>No expenses or discounts recorded</h4>
                    <p>No expenses or discounts were recorded for this submission.</p>
                </div>
                @endif
        </div>

        <!-- Inventory Sales Section -->
        <div class="section">
            <h2><i class="bi bi-box-seam"></i> Inventory Sales (used today & available)</h2>
                @if(isset($inventorySales) && $inventorySales->count())
                <table class="professional-table">
                        <thead>
                            <tr>
                            <th><i class="bi bi-box"></i> Item</th>
                            <th><i class="bi bi-currency-dollar"></i> Price</th>
                            <th><i class="bi bi-hash"></i> Quantity Used</th>
                            <th><i class="bi bi-calculator"></i> Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inventorySales as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>₱{{ number_format($item->price ?? 0, 2) }}</td>
                                    <td>{{ number_format($item->quantity_used ?? 0, 2) }}</td>
                                    <td>₱{{ number_format($item->subtotal ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                            <th colspan="3"><i class="bi bi-calculator"></i> Total</th>
                            <th>₱{{ number_format($totalInventorySales ?? 0, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                @else
                <div class="no-data">
                    <i class="bi bi-inbox"></i>
                    <h4>No inventory records for this date</h4>
                    <p>No inventory sales were recorded for this submission.</p>
                </div>
                @endif
        </div>

        <!-- Machine Counter Readings Section -->
        <div class="section">
            <h2><i class="bi bi-gear"></i> Machine Counter Readings</h2>
                @if (!empty($dailySubmission->data['machine_readings']))
                <table class="professional-table">
                        <thead>
                            <tr>
                            <th><i class="bi bi-hash"></i> #</th>
                            <th><i class="bi bi-droplet"></i> Washer</th>
                            <th><i class="bi bi-wind"></i> Dryer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dailySubmission->data['machine_readings'] as $index => $reading)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ number_format($reading['washer'], 2) }}</td>
                                    <td>{{ number_format($reading['dryer'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                <div class="no-data">
                    <i class="bi bi-inbox"></i>
                    <h4>No machine readings recorded</h4>
                    <p>No machine counter readings were recorded for this submission.</p>
                </div>
                @endif
            </div>

        <!-- Comment Section -->
        <div class="section">
            <h2><i class="bi bi-chat-dots"></i> Comment</h2>
            <div class="comment-section">
                <h4><i class="bi bi-chat-square-text"></i> Staff Comment</h4>
                <div class="comment-content">
                    {{ $dailySubmission->content ?: 'No comment provided.' }}
        </div>
            </div>
        </div>

        <!-- Performed By Section -->
        <div class="section">
            <h2><i class="bi bi-person-check"></i> Performed By</h2>
            <div class="info-card">
                <h4><i class="bi bi-person-circle"></i> Submission Performed By</h4>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ ($dailySubmission->data['performed_by']['first_name'] ?? 'N/A') . ' ' . ($dailySubmission->data['performed_by']['last_name'] ?? '') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection