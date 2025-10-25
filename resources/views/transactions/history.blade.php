@extends('layouts.app')
@section('title', 'Transaction Edit History')

@section('content')
<style>
/* Transactions history professional card styles */
.transactions-container {
    padding: 1.5rem;
    background: #f6f7fb;
    min-height: 100vh;
}
.history-header {
    background: linear-gradient(135deg, #6b5bff 0%, #7b3fb2 100%);
    color: #fff;
    padding: 1rem 1.25rem;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    margin-bottom: 1rem;
}
.history-title { font-size: 1.25rem; font-weight:700; margin:0; }
.history-sub { opacity:0.95; margin:0; font-size:0.95rem }
.history-card { background: #fff; border-radius: 10px; padding: 1rem; box-shadow: 0 6px 18px rgba(0,0,0,0.04); }
.kpi-row { display:flex; gap:1rem; flex-wrap:wrap; margin: 0.75rem 0 1rem 0; }
.kpi { background:#fff; border-radius:10px; padding:0.65rem 0.85rem; display:flex; align-items:center; gap:0.75rem; min-width:180px; box-shadow:0 4px 12px rgba(0,0,0,0.04);} 
.kpi .kpi-icon { width:44px; height:44px; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.05rem }
.kpi .kpi-body { display:flex; flex-direction:column }
.kpi .kpi-title { font-size:0.85rem; color:#6c757d }
.kpi .kpi-value { font-weight:700; font-size:1.05rem; color:#222 }
.table-responsive { overflow:auto; }
.history-table { width:100%; border-collapse:collapse; font-size:0.95rem }
.history-table thead th { text-align:left; padding:0.85rem 0.75rem; background:#fbfbff; color:#333; font-weight:600; position:sticky; top:0; }
.history-table tbody td { padding:0.7rem 0.75rem; border-bottom:1px solid #eef1f6 }
.badge-status { padding:0.25rem 0.5rem; border-radius:999px; font-size:0.8rem; font-weight:600 }
.status-pending { background:#fff4e5; color:#7a5900 }
.status-completed { background:#e6ffef; color:#0f7a3f }
.status-canceled { background:#ffecec; color:#9b2a2a }
.back-row { margin-top:1rem; display:flex; justify-content:flex-end }
.btn-back { background:transparent; border:2px solid #6b5bff; color:#6b5bff; padding:0.45rem 0.85rem; border-radius:8px; font-weight:600; text-decoration:none }
@media (max-width:768px){ .kpi { min-width:140px } .history-title{font-size:1rem} }
</style>

<div class="transactions-container">
    <div class="history-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="history-title">Edit History for Transaction #{{ $transaction->id }}</h2>
            <p class="history-sub">View recorded changes and who made them</p>
        </div>
        <div>
            <small class="text-white">Last updated: {{ optional($histories->first())->created_at ? $histories->first()->created_at->diffForHumans() : '—' }}</small>
        </div>
    </div>

    @if (session('error'))
        <div class="history-card mb-3 text-danger">{{ session('error') }}</div>
    @endif

    <div class="kpi-row">
        <div class="kpi">
            <div class="kpi-icon" style="background:linear-gradient(135deg,#6b5bff,#7b3fb2)"><i class="fas fa-edit"></i></div>
            <div class="kpi-body">
                <div class="kpi-title">Total Edits</div>
                <div class="kpi-value">{{ $histories->count() }}</div>
            </div>
        </div>

        <div class="kpi">
            <div class="kpi-icon" style="background:linear-gradient(135deg,#4facfe,#00f2fe)"><i class="fas fa-user"></i></div>
            <div class="kpi-body">
                <div class="kpi-title">Customer</div>
                <div class="kpi-value">{{ $transaction->customer_name ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="kpi">
            <div class="kpi-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c)"><i class="fas fa-receipt"></i></div>
            <div class="kpi-body">
                <div class="kpi-title">Transaction Type</div>
                <div class="kpi-value">{{ ucfirst($transaction->transaction_type ?? 'N/A') }}</div>
            </div>
        </div>
    </div>

    <div class="history-card">
        @if ($histories->isNotEmpty())
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Edited At</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Batches</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Service Status</th>
                            <th>Type</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Edited By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($histories as $history)
                            <tr>
                                <td>{{ $history->created_at->format('M d, Y h:i A') }}</td>
                                <td>{{ $history->customer_name ?? 'N/A' }}</td>
                                <td>{{ $history->serviceType->name ?? 'Unknown' }}</td>
                                <td>{{ $history->batches ?? 'N/A' }}</td>
                                <td>₱{{ number_format($history->amount ?? 0, 2) }}</td>
                                <td>{{ $history->description ?? 'N/A' }}</td>
                                <td>
                                    @php $s = strtolower($history->status ?? 'unknown'); @endphp
                                    <span class="badge-status {{ $s == 'pending' ? 'status-pending' : ($s == 'completed' ? 'status-completed' : ($s == 'canceled' ? 'status-canceled' : '')) }}">{{ $history->status ?? 'N/A' }}</span>
                                </td>
                                <td>{{ $history->washing_status ?? 'N/A' }}</td>
                                <td>{{ ucfirst($history->transaction_type ?? 'N/A') }}</td>
                                <td>{{ $history->action ?? 'N/A' }}</td>
                                <td>{{ $history->details ?? 'N/A' }}</td>
                                <td>{{ $history->user->name ?? 'Unknown' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">No edit history available for this transaction.</p>
        @endif
    </div>

    <div class="back-row">
        <a href="{{ route('transactions.index', ['openModal' => $transaction->id]) }}" class="btn-back">&larr; Back to Transactions</a>
    </div>
</div>

@endsection