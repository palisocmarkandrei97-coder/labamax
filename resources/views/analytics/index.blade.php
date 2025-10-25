@extends('layouts.app')

@section('title', 'Analytics Overview')
@section('content')
<style>
/* Chart Transitions */
#revenueTrendsChart,
#branchRevenueTrendsChart {
    transition: opacity 0.2s ease-in-out;
    opacity: 1;
    width: 100% !important;
    height: 400px !important;
}

/* Service Type Breakdown: let the container define the preferred width and the canvas fill it */
#serviceChart {
    transition: opacity 0.2s ease-in-out;
    opacity: 1;
    /* fill the parent container so Chart.js sizing (maintainAspectRatio:false) works */
    width: 100% !important;
    max-width: 100% !important;
    height: 400px !important;
    display: block;
    margin: 0 auto;
}

/* Preferred container width controls final chart size */
.service-graph {
    flex: 0 0 auto;
    width: 800px; /* preferred width */
    max-width: 100%; /* shrink on small screens */
    display: flex;
    justify-content: center;
    align-items: center;
    min-width: 280px;
}

.service-type-layout {
    align-items: center;
    justify-content: space-between;
}

/* Professional paginator styles for repeat customers */
.repeat-pagination {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.repeat-pagination nav { display: inline-block; }

.repeat-pagination .pagination {
    display: inline-flex;
    list-style: none;
    padding: 0;
    margin: 0;
    background: transparent;
    border-radius: 999px;
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(16,24,40,0.04);
}

.repeat-pagination .page-item { margin: 0; }

.repeat-pagination .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 36px;
    padding: 0 12px;
    border: none;
    background: #fff;
    color: #374151;
    text-decoration: none;
    font-weight: 600;
    border-right: 1px solid rgba(15,23,42,0.04);
    transition: background 120ms ease, color 120ms ease, transform 80ms ease;
}

.repeat-pagination .page-link:hover,
.repeat-pagination .page-link:focus {
    background: #f1f5f9;
    color: #0f172a;
    transform: translateY(-1px);
}

.repeat-pagination .page-item.active .page-link {
    background: linear-gradient(90deg,#667eea,#764ba2);
    color: #fff;
}

.repeat-pagination .page-link[aria-disabled="true"],
.repeat-pagination .page-link.disabled {
    opacity: 0.45;
    pointer-events: none;
}

.repeat-pagination .sr-only { position: absolute; left: -9999px; }
    gap: 24px;
    min-height: 400px;
}

.service-legend {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 400px;
    overflow-y: auto;
    padding-right: 10px;
}

.service-legend::-webkit-scrollbar {
    width: 4px;
}

.service-legend::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.service-legend::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}
/* Branch analysis panel and chart styles - ensure smooth transitions */
.chart-container {
    position: relative;
}
.chart-container canvas {
    position: absolute;
    left: 0;
    top: 0;
    width: 100% !important;
    height: 420px !important;
    transition: opacity 220ms ease-in-out;
}
.branch-analysis {
    position: relative;
    margin-top: 440px; /* Space for the absolute-positioned chart */
    padding-top: 18px;
    opacity: 1;
    max-height: 1000px;
    transition: opacity 220ms ease-in-out, max-height 320ms ease-in-out;
}
.branch-analysis[style*="display: none"] {
    opacity: 0;
    max-height: 0;
    overflow: hidden;
}
.branch-analysis .branch-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 14px;
}

.service-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    background: white;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
}

.service-item:hover {
    transform: translateX(2px);
    border-color: #cbd5e1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.service-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.service-info {
    flex-grow: 1;
}

.service-name {
    font-weight: 500;
    color: #1e293b;
    font-size: 0.9rem;
    margin-bottom: 2px;
}

.service-count {
    color: #64748b;
    font-size: 0.8rem;
}
.chart-section {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 24px;
    margin-bottom: 30px;
    transition: box-shadow 0.3s ease;
}

.chart-section:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.07);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.chart-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2a7a4f;
    display: flex;
    align-items: center;
}

.chart-actions {
    display: flex;
    gap: 10px;
}

.btn-action {
    background: #f7f9fa;
    border: none;
    color: #333;
    font-weight: 500;
    border-radius: 8px;
    padding: 8px 14px;
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-action:hover {
    background: #e3f2ed;
    color: #2a7a4f;
}

.service-type-layout {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.service-graph {
    flex: 1 1 60%;
    min-width: 280px;
}

.service-details {
    flex: 1 1 35%;
    min-width: 220px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #888;
}

.empty-state .icon-lg {
    font-size: 2rem;
    color: #ccc;
    margin-bottom: 10px;
}


.service-details {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.service-stat {
    margin-bottom: 15px;
}

.service-stat h4 {
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 8px;
}

.service-stat .value {
    color: #1e293b;
    font-size: 1.1rem;
    font-weight: 600;
}

.chart-actions button {
    position: relative;
    padding: 8px 16px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.chart-actions button:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.chart-actions button.active {
    background: #667eea;
    border-color: #667eea;
    color: white;
}

.chart-actions button i {
    font-size: 1.1rem;
}

/* Analytics Dashboard Styles */
.analytics-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
    background: #f8fafc;
    min-height: 100vh;
}

/* Header Section */
.analytics-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 18px;
    color: white;
    box-shadow: 0 8px 22px rgba(102, 126, 234, 0.22);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.header-title h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-title p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
}

.export-buttons {
    display: flex;
    gap: 12px;
}

.export-buttons a {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.export-buttons a:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Filter Card */
.filter-card {
    background: white;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 18px;
    box-shadow: 0 3px 16px rgba(0, 0, 0, 0.06);
    border: 1px solid #e6edf3;
}

.filter-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}

.filter-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-form {
    display: grid;
    /* desktop: 5 columns so fields sit in one row */
    grid-template-columns: repeat(5, minmax(160px, 1fr));
    gap: 12px;
    margin-bottom: 12px;
    align-items: end; /* align labels/inputs neatly */
}

/* medium screens: 3 columns */
@media (max-width: 1100px) {
    .filter-form { grid-template-columns: repeat(3, minmax(160px, 1fr)); }
}

/* small screens: 2 columns */
@media (max-width: 720px) {
    .filter-form { grid-template-columns: repeat(2, minmax(140px, 1fr)); }
}

/* very small: single column */
@media (max-width: 440px) {
    .filter-form { grid-template-columns: 1fr; }
}

@media (max-width: 720px) {
    .filter-actions { grid-column: 1 / -1; justify-content: center; }
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group label {
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
}

.form-group input,
.form-group select {
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: white;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.filter-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
    /* ensure actions appear at the far right on desktop */
    grid-column: 5 / 6;
}

.filter-actions button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.filter-actions button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

/* Key Metrics Dashboard */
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
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.metric-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.metric-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 16px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.metric-content h3 {
    font-size: 0.9rem;
    font-weight: 500;
    color: #64748b;
    margin: 0 0 8px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.metric-value {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.metric-description {
    font-size: 0.85rem;
    color: #64748b;
    margin: 0;
}

/* Chart Sections */
.chart-section {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 32px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.chart-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.chart-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.chart-actions button {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
}

.chart-actions button:hover {
    background: #e2e8f0;
    color: #334155;
}

/* Chart Container Styling */
.chart-container {
    position: relative;
    height: 400px;
    margin: 20px 0;
    background: #fafbfc;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e2e8f0;
}

.chart-container canvas {
    display: block !important;
    max-width: 100% !important;
    max-height: 100% !important;
    width: 100% !important;
    height: 400px !important;
}

/* Enhanced Modals */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(8px);
    padding: 20px;
}

.modal.is-open {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    background: white;
    border-radius: 20px;
    max-width: 700px;
    width: 100%;
    max-height: 85vh;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
    transform: scale(0.9) translateY(20px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.modal.is-open .modal-content {
    transform: scale(1) translateY(0);
}

.modal-header {
    padding: 32px 32px 0 32px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 0;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 20px 20px 0 0;
}

.modal-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.modal-title i {
    color: #667eea;
    font-size: 1.5rem;
}

.modal-subtitle {
    font-size: 0.95rem;
    color: #64748b;
    margin: 0;
    font-weight: 400;
}

.modal-close {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid #e2e8f0;
    padding: 12px;
    border-radius: 12px;
    cursor: pointer;
    color: #64748b;
    transition: all 0.3s ease;
    font-weight: 500;
    backdrop-filter: blur(10px);
}

.modal-close:hover {
    background: #f1f5f9;
    color: #334155;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.modal-body {
    padding: 32px;
    max-height: calc(85vh - 120px);
    overflow-y: auto;
}

/* Custom scrollbar for modal body */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Enhanced Suggestion Items */
.suggestion-item {
    display: flex;
    gap: 14px;
    padding: 16px;
    background: linear-gradient(135deg, #ffffff 0%, #f7fafc 100%);
    border-radius: 12px;
    margin-bottom: 12px;
    border-left: 4px solid #667eea;
    transition: all 0.22s ease;
    box-shadow: 0 4px 14px rgba(16, 24, 40, 0.04);
    border: 1px solid #eef3f7;
}

.suggestion-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    border-left-color: #764ba2;
}

.suggestion-number {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.95rem;
    flex-shrink: 0;
    box-shadow: 0 6px 18px rgba(102, 126, 234, 0.12);
}

.suggestion-content {
    flex: 1;
}

.suggestion-content h4 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.suggestion-content h4::before {
    content: '💡';
    font-size: 1.2rem;
}

.suggestion-content p {
    color: #475569;
    margin: 0;
    line-height: 1.5;
    font-size: 0.92rem;
}

/* Enhanced Summary Cards */
.summary-grid {
    display: grid;
        <div class="modal-header">
            <div>
                <h5 class="modal-title"><i class="bi bi-building"></i> Branch Revenue Summary</h5>
                <p class="modal-subtitle">High-level KPIs and quick branch insights</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <a href="{{ route('analytics.export', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'branchStats'
                ]) }}" class="action-link">Export CSV</a>

                <a href="{{ route('analytics.export-pdf', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'branchStats'
                ]) }}" class="action-link">Export PDF</a>

                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-branchStats').classList.remove('is-open')">✕ Close</button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalBranchRevenue = $branchStats->sum('total_revenue');
                $avgBranchRevenue = $branchStats->avg('total_revenue');
                $topBranch = $branchStats->sortByDesc('total_revenue')->first();
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Revenue</h4>
                    <div class="value">₱{{ number_format($totalBranchRevenue ?? 0, 2) }}</div>
                    <div class="description">All branches combined</div>
                </div>

                <div class="summary-card">
                    <h4>Top Branch</h4>
                    <div class="value">{{ data_get($topBranch, 'branch.name', data_get($topBranch, 'branch_name', 'N/A')) }}</div>
                    <div class="description">₱{{ number_format(data_get($topBranch, 'total_revenue', 0), 2) }}</div>
                </div>

                <div class="summary-card">
                    <h4>Average Branch</h4>
                    <div class="value">₱{{ number_format($avgBranchRevenue ?? 0, 2) }}</div>
                    <div class="description">Mean revenue per branch</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Branches Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Revenue</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalBranchRevenue ?: 1; @endphp
                            @foreach($branchStats->sortByDesc('total_revenue')->take(8) as $b)
                                <tr>
                                    <td>{{ data_get($b, 'branch.name', data_get($b, 'branch_name', 'N/A')) }}</td>
                                    <td>₱{{ number_format(data_get($b, 'total_revenue', 0), 2) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($b, 'total_revenue', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    content: '📊';
    font-size: 0.9rem;
}

.summary-card .value {
    font-size: 2rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 8px 0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.summary-card .description {
    font-size: 0.85rem;
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

/* Enhanced Tables */
.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
}

.data-table th,
.data-table td {
    padding: 16px 20px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}

.data-table th {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    font-weight: 700;
    color: #374151;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0;
}

.data-table td {
    color: #475569;
    font-weight: 500;
}

.data-table tbody tr {
    transition: all 0.2s ease;
}

.data-table tbody tr:hover {
    background: #f8fafc;
    transform: scale(1.01);
}

.data-table tbody tr:last-child td {
    border-bottom: none;
}

/* Enhanced Customer Info */
.customer-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    margin-right: 16px;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    border: 3px solid white;
}

.customer-info {
    display: flex;
    align-items: center;
    padding: 8px 0;
}

.customer-details h4 {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 6px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.customer-details h4::before {
    content: '👤';
    font-size: 0.9rem;
}

.customer-details p {
    font-size: 0.85rem;
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .analytics-container {
        padding: 16px;
    }
    
    .header-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-title h1 {
        font-size: 2rem;
    }
    
    .export-buttons {
        width: 100%;
        justify-content: flex-start;
    }
    
    .filter-form {
        grid-template-columns: 1fr;
    }
    
    .metrics-grid {
        grid-template-columns: 1fr;
    }
    
    .chart-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .chart-actions {
        width: 100%;
        justify-content: flex-start;
    }
    
    .modal-content {
        width: 95%;
        margin: 20px;
    }
}

@media (max-width: 480px) {
    .analytics-header {
        padding: 20px;
    }
    
    .header-title h1 {
        font-size: 1.75rem;
    }
    
    .export-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .export-buttons a {
        justify-content: center;
    }
    
    .chart-container {
        height: 300px;
    }
}

/* Loading States */
.loading {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #64748b;
}

.loading::after {
    content: '';
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-top: 2px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 12px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Empty States */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #64748b;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 16px;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0 0 8px 0;
    color: #374151;
}

.empty-state p {
    margin: 0;
    font-size: 0.95rem;
}

/* Enhanced Chart Loading States */
.chart-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 400px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 1.1rem;
    font-weight: 500;
    position: relative;
    overflow: hidden;
}

.chart-loading::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Enhanced Chart Containers */
.chart-container {
    position: relative;
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #f1f5f9;
    transition: all 0.3s ease;
    overflow: hidden;
}

.chart-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 16px 16px 0 0;
}

.chart-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.chart-container canvas {
    display: block !important;
    max-width: 100% !important;
    max-height: 100% !important;
    width: 100% !important;
    height: 400px !important;
    border-radius: 8px;
}

.chart-loading::after {
    content: '';
    width: 24px;
    height: 24px;
    border: 3px solid #e2e8f0;
    border-top: 3px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 12px;
}

/* Chart Error States */
.chart-error {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 400px;
    background: #fef2f2;
    border-radius: 8px;
    border: 1px solid #fecaca;
    color: #dc2626;
    text-align: center;
    padding: 20px;
}

.chart-error i {
    font-size: 3rem;
    margin-bottom: 16px;
    opacity: 0.7;
}

/* Ensure all canvas elements are visible */
canvas {
    display: block !important;
    max-width: 100% !important;
    height: auto !important;
}

/* Chart.js responsive fixes */
.chartjs-render-monitor {
    display: block !important;
}

/* Action Buttons in Modals */
.modal-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #f1f5f9;
}

.modal-actions a {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.modal-actions a:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.modal-actions a:last-child {
    background: #f1f5f9;
    color: #475569;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.modal-actions a:last-child:hover {
    background: #e2e8f0;
    color: #334155;
}

/* How to Act Section */
.how-to-act {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    padding: 24px;
    border-radius: 16px;
    margin-top: 24px;
    border-left: 5px solid #0ea5e9;
}

.how-to-act h6 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0c4a6e;
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.how-to-act h6::before {
    content: '🎯';
    font-size: 1.2rem;
}

.how-to-act ul {
    margin: 0;
    padding-left: 20px;
}

.how-to-act li {
    color: #0c4a6e;
    margin-bottom: 8px;
    font-weight: 500;
    line-height: 1.5;
}

/* Utility Classes */
.text-center { text-align: center; }
.text-right { text-align: right; }
.mb-0 { margin-bottom: 0; }
.mb-1 { margin-bottom: 0.25rem; }
.mb-2 { margin-bottom: 0.5rem; }
.mb-3 { margin-bottom: 0.75rem; }
.mb-4 { margin-bottom: 1rem; }
.mt-0 { margin-top: 0; }
.mt-1 { margin-top: 0.25rem; }
.mt-2 { margin-top: 0.5rem; }
.mt-3 { margin-top: 0.75rem; }
.mt-4 { margin-top: 1rem; }
</style>
<div class="analytics-container">
    <!-- Header Section -->
<div class="analytics-header">
    <div class="header-content">
        <div class="header-title">
            <h1>
                <i class="fas fa-chart-line"></i>
                Analytics Dashboard
            </h1>
            <p>Comprehensive insights into your laundry business performance</p>
        </div>
        <div class="header-actions">
            <div class="export-buttons">
                <a href="{{ route('analytics.export', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit
                ]) }}">
                    <i class="fas fa-file-csv"></i>
                    Export CSV
                </a>
                <a href="{{ route('analytics.export-pdf', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit
                ]) }}">
                    <i class="fas fa-file-pdf"></i>
                    Export PDF
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="filter-card">
    <div class="filter-header">
        <h3>
            <i class="fas fa-filter"></i>
            Filter Analytics
        </h3>
    </div>

    <form method="GET" action="{{ route('analytics') }}">
        <div class="filter-form">
            <div class="form-group">
                <label for="start_date">
                    <i class="fas fa-calendar-alt"></i>
                    From Date
                </label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate->format('Y-m-d') }}">
                @error('start_date')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_date">
                    <i class="fas fa-calendar-alt"></i>
                    To Date
                </label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate->format('Y-m-d') }}">
                @error('end_date')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="branch_id">
                    <i class="fas fa-building"></i>
                    Branch
                </label>
                <select name="branch_id" id="branch_id">
                    <option value="" {{ !$branchId ? 'selected' : '' }}>
                        {{ $user->role === 'admin' ? 'All Branches' : 'My Branch' }}
                    </option>
                    @foreach (\App\Models\Branch::all() as $branch)
                        @if ($user->role === 'admin' || $user->branch_id == $branch->id)
                            <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('branch_id')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="granularity">
                    <i class="fas fa-clock"></i>
                    Granularity
                </label>
                <select name="granularity" id="granularity">
                    <option value="daily" {{ $granularity === 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="monthly" {{ $granularity === 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>

            <div class="form-group">
                <label for="service_limit">
                    <i class="fas fa-concierge-bell"></i>
                    Service Filter
                </label>
                <select name="service_limit" id="service_limit">
                    <option value="" {{ !$serviceLimit ? 'selected' : '' }}>All Services</option>
                    <option value="5" {{ $serviceLimit == '5' ? 'selected' : '' }}>Top 5 Services</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit">
                    <i class="fas fa-search"></i>
                    Apply Filters
                </button>
            </div>
        </div>
    </form>
</div>


   <!-- Key Metrics Dashboard -->
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-icon">
            <i class="bi bi-trophy-fill"></i>
        </div>
        <div class="metric-content">
            <h3>Top Branch</h3>
            @php
                $topBranch = $branchStats->sortByDesc('total_revenue')->first();
            @endphp
            @if($topBranch)
                <div class="metric-value">{{ data_get($topBranch, 'branch.name', 'Unknown') }}</div>
                <div class="metric-description">₱{{ number_format(data_get($topBranch, 'total_revenue', 0), 2) }} revenue</div>
            @else
                <div class="metric-value">No Data</div>
                <div class="metric-description">No branch revenue available</div>
            @endif
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon">
            <i class="bi bi-cart-fill"></i>
        </div>
        <div class="metric-content">
            <h3>Total Orders</h3>
            <div class="metric-value">{{ $revenueTrends->sum('total_orders') ?? 0 }}</div>
            <div class="metric-description">Orders in selected range</div>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon">
            <i class="bi bi-cash-stack"></i>
        </div>
        <div class="metric-content">
            <h3>Total Sales</h3>
            <div class="metric-value">₱{{ number_format($revenueTrends->sum('total_sales') ?? 0, 2) }}</div>
            <div class="metric-description">Revenue in selected range</div>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="metric-content">
            <h3>Unique Customers</h3>
            <div class="metric-value">{{ $customerRetention['total_customers'] ?? 0 }}</div>
            <div class="metric-description">Distinct customers</div>
        </div>
    </div>
</div>



  <div class="chart-section">
    <!-- Header -->
    <div class="chart-header">
        <h5 class="chart-title">{{ ucfirst($granularity) }} Revenue Trends</h5>
        <div class="chart-actions">
            <button type="button" id="toggleBranchComparison" onclick="toggleBranchComparison()">
                <i class="bi bi-bar-chart"></i>
                <span>Total revenue</span>
            </button>

            <button type="button"
                onclick="document.getElementById('summaryModal-revenue').classList.add('is-open')"
                data-opens-modal="true">
                <i class="bi bi-list-ul"></i>
                <span>Summary</span>
            </button>

            <button type="button"
                onclick="document.getElementById('suggestionsModalRevenue').classList.add('is-open')"
                data-opens-modal="true">
                <i class="bi bi-lightbulb"></i>
                <span>Suggestions</span>
            </button>
        </div>
    </div>

    <div class="chart-container">
        @if ($revenueTrends->isNotEmpty())
            <!-- Main + Branch Chart -->
            <canvas id="revenueTrendsChart" style="display: block; height: 420px;"></canvas>
            <canvas id="branchRevenueTrendsChart" style="display: none; height: 420px;"></canvas>

            <!-- Branch Analysis Panel -->
            <div id="branchAnalysisPanel" class="branch-analysis" style="display: none;">
                <!-- Header -->
                <div class="branch-analysis-header">
                    <h6>Branch Performance Analysis</h6>
                    <p>Detailed comparison for {{ $startDate->format('F j, Y') }} — {{ $endDate->format('F j, Y') }}</p>
                </div>

                <!-- Branch Grid -->
                <div class="branch-grid">
                    @foreach($branchStats as $branch)
                        @php
                            $trendArray = data_get($branch, 'revenue_trends', []);
                            $trend = collect($trendArray)->values()->all();
                            $currentRevenue = !empty($trend) ? (data_get(end($trend), 'total_sales', 0)) : 0;
                            $previousRevenue = !empty($trend) ? (data_get(reset($trend), 'total_sales', 0)) : 0;
                            $percentChange = $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : 0;
                        @endphp

                        <div class="branch-card">
                            <div class="branch-card-header">
                                <h6>{{ $branch['branch']['name'] }}</h6>
                                <span class="branch-change {{ $percentChange >= 0 ? 'positive' : 'negative' }}">
                                    {{ $percentChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($percentChange), 1) }}%
                                </span>
                            </div>

                            <!-- Key Metrics -->
                            <div class="branch-metrics">
                                <div>
                                    <div class="metric-label">Total Revenue</div>
                                    <div class="metric-value">₱{{ number_format($branch['total_revenue'], 2) }}</div>
                                </div>
                                <div>
                                    <div class="metric-label">Avg Daily Revenue</div>
                                    <div class="metric-value">
                                        ₱{{ number_format($branch['total_revenue'] / max(1, count($trend)), 2) }}
                                    </div>
                                </div>
                            </div>

                            <!-- Performance Details -->
                            <div class="branch-performance">
                                @php
                                    $peakRevenue = collect($trend)->sortByDesc('total_sales')->first();
                                    $revenueValues = collect($trend)->pluck('total_sales')->filter(fn($v) => $v !== null);
                                    $consistency = $revenueValues->count() > 0 ? 
                                        (1 - ($revenueValues->std() / ($revenueValues->avg() ?: 1))) * 100 : 0;
                                @endphp

                                <div class="metric-block">
                                    <div class="metric-label">Peak Revenue Day</div>
                                    <div class="metric-info">
                                        @if($peakRevenue)
                                            {{ \Carbon\Carbon::parse(data_get($peakRevenue, 'date'))->format('M j, Y') }}
                                            <span class="metric-sub">(₱{{ number_format(data_get($peakRevenue, 'total_sales', 0), 2) }})</span>
                                        @else
                                            <span class="metric-sub">No data</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="metric-block">
                                    <div class="metric-label">Revenue Consistency</div>
                                    <div class="consistency-bar">
                                        <div class="consistency-fill" 
                                            style="width:{{ min(100, max(0, $consistency)) }}%;
                                            background:{{ $consistency >= 70 ? '#22c55e' : ($consistency >= 50 ? '#eab308' : '#ef4444') }}">
                                        </div>
                                    </div>
                                    <div class="consistency-text">{{ number_format($consistency, 1) }}% stable</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Insights Section -->
                <div class="branch-insights">
                    <h6>Key Insights</h6>
                    <div class="insight-grid">
                        @php
                            $topBranch = $branchStats->sortByDesc('total_revenue')->first();
                            $bottomBranch = $branchStats->sortBy('total_revenue')->first();
                            $avgRevenue = $branchStats->avg('total_revenue');
                        @endphp
                        <div class="insight-card">
                            <div class="insight-title">Top Performing Branch</div>
                            <div class="insight-main">{{ $topBranch['branch']['name'] }}</div>
                            <div class="insight-sub">₱{{ number_format($topBranch['total_revenue'], 2) }}</div>
                        </div>

                        <div class="insight-card">
                            <div class="insight-title">Revenue Spread</div>
                            <div class="insight-main">
                                ₱{{ number_format($topBranch['total_revenue'] - $bottomBranch['total_revenue'], 2) }}
                            </div>
                            <div class="insight-sub">Difference between highest and lowest</div>
                        </div>

                        <div class="insight-card">
                            <div class="insight-title">Average Branch Revenue</div>
                            <div class="insight-main">₱{{ number_format($avgRevenue, 2) }}</div>
                            <div class="insight-sub">Mean across all branches</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-chart-line"></i>
                <h3>No Data Available</h3>
                <p>No revenue data available for the selected period.</p>
            </div>
        @endif
    </div>
</div>


<!-- Suggestions Modal -->
<div id="suggestionsModalRevenue" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-lightbulb"></i>
                    Revenue Trends Suggestions
                </h5>
                <p class="modal-subtitle">Actionable ideas to improve revenue performance</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModalRevenue').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['revenueTrends']))
                    <div>
                        @foreach ($suggestions['revenueTrends'] as $idx => $suggestion)
                            @php
                                $suggestionText = preg_replace_callback('/\b(\d{4}-\d{2}-\d{2})\b/', function ($m) {
                                    try {
                                        return \Carbon\Carbon::parse($m[1])->format('F j Y');
                                    } catch (\Exception $e) {
                                        return $m[1];
                                    }
                                }, $suggestion);
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $suggestionText }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div class="how-to-act">
                <h6>How to act</h6>
                <p>Use these suggestions as short-term experiments. Track performance weekly and revert changes that don't improve revenue.</p>
                <div class="modal-actions">
                    <a href="{{ route('analytics') }}">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'revenue'
                    ]) }}">
                        <i class="fas fa-download"></i> Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


     <div>
        <div class="chart-section">
            <div class="chart-card">
               <div class="chart-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Service Type Breakdown</h5>
    
    <div class="chart-actions">
        <button type="button"
            onclick="document.getElementById('summaryModal-serviceStats').classList.add('is-open')"
            data-opens-modal="true">
            <i class="bi bi-list-ul"></i> Summary
        </button>
        <button type="button"
            onclick="document.getElementById('suggestionsModal-serviceStats').classList.add('is-open')"
            data-opens-modal="true">
            <i class="bi bi-lightbulb"></i> Suggestions
        </button>
    </div>
</div>


                <div class="chart-body mt-3">
                    @if ($serviceStats->isNotEmpty())
                        <div class="chart-container">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="small text-muted">Total Services</div>
                                    <div class="h5 mb-0">{{ $serviceStats->sum('transaction_count') }}</div>
                                </div>
                                <div>
                                    <div class="small text-muted">Unique Services</div>
                                    <div class="h5 mb-0">{{ $serviceStats->count() }}</div>
                                </div>
                                <div>
                                    <div class="small text-muted">Top Service</div>
                                    <div class="h6 mb-0">{{ data_get($serviceStats->sortByDesc('transaction_count')->first(),'serviceType.name','N/A') }}</div>
                                </div>
                            </div>
                            <div style="height:320px;">
                                <canvas id="serviceChart"></canvas>
                            </div>
                        </div>
                    @else
                        <div class="empty-state text-center py-4">
                            <p class="text-muted mb-0">No service type data available for the selected period.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>



    <!-- Branch Revenue Section -->
<div class="chart-section">
    <div class="chart-header">
        <h5 class="chart-title">Branch Revenue Comparison</h5>
        <div class="chart-actions">
            <button type="button"
                onclick="document.getElementById('summaryModal-branchStats').classList.add('is-open')"
                data-opens-modal="true">
                <i class="bi bi-list-ul"></i> Summary
            </button>
            <button type="button"
                onclick="document.getElementById('suggestionsModal-branchStats').classList.add('is-open')"
                data-opens-modal="true">
                <i class="bi bi-lightbulb"></i> Suggestions
            </button>
        </div>
    </div>

    <div class="chart-container">
        @if ($branchStats->isNotEmpty())
            <canvas id="branchRevenueChart"></canvas>
        @else
            <div class="empty-state">
                <i class="fas fa-building"></i>
                <h3>No Branch Data</h3>
                <p>No branch revenue data available for the selected period.</p>
            </div>
        @endif
    </div>
</div>


<!-- Suggestions Modal: Service Type Breakdown -->
<div id="suggestionsModal-serviceStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title"><i class="bi bi-lightbulb"></i> Service Type Breakdown Suggestions</h5>
                <small>Ideas to increase revenue and efficiency per service type</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-serviceStats').classList.remove('is-open')">Close</button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['serviceStats']))
                    <div>
                        @foreach ($suggestions['serviceStats'] as $idx => $suggestion)
                            @php
                                $text = preg_replace_callback(
                                    '/\b(\d{4}-\d{2}-\d{2})\b/',
                                    function ($m) { 
                                        try { 
                                            return \Carbon\Carbon::parse($m[1])->format('F j Y'); 
                                        } catch (\Exception $e) { 
                                            return $m[1]; 
                                        } 
                                    }, 
                                    $suggestion
                                );
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <p>Start with A/B tests on promotions and priority services. Monitor uplift for 2–4 weeks.</p>
                <div class="chart-actions">
                    <a href="{{ route('analytics') }}">Open Analytics</a>
                    <a href="{{ route('analytics.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'section' => 'serviceStats']) }}">Export</a>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="suggestionsModal-branchStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title"><i class="bi bi-lightbulb"></i> Branch Revenue Comparison Suggestions</h5>
                <small>Ideas to increase revenue and operational efficiency per branch</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-branchStats').classList.remove('is-open')">Close</button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['branchStats']))
                    <div class="suggestions-container">
                        @foreach ($suggestions['branchStats'] as $idx => $suggestion)
                            @php
                                $text = preg_replace_callback('/\b(\d{4}-\d{2}-\d{2})\b/', function ($m) {
                                    try { return \Carbon\Carbon::parse($m[1])->format('F j Y'); } catch (\Exception $e) { return $m[1]; }
                                }, $suggestion);
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <p>Use these suggestions as short-term experiments. Track performance weekly and revert changes that don't improve branch revenue.</p>
                <div class="modal-actions">
                    <a href="{{ route('analytics') }}">
                        <i class="fas fa-chart-line"></i>
                        Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'section' => 'branchStats']) }}">
                        <i class="fas fa-download"></i>
                        Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


       <div class="chart-section">
    <div class="chart-header">
        <h5 class="chart-title">Customer Retention Rate</h5>
        <div class="chart-actions">
            <button type="button"
                onclick="document.getElementById('summaryModal-customerRetention').classList.add('is-open')">
                <i class="bi bi-list-ul"></i> Summary
            </button>
            <button type="button"
                onclick="document.getElementById('suggestionsModal-customerRetention').classList.add('is-open')">
                <i class="bi bi-lightbulb"></i> Suggestions
            </button>
        </div>
    </div>

    <div class="chart-container">
        @if ($customerRetention['total_customers'] > 0)
            <canvas id="customerRetentionChart"></canvas>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No Customer Data</h3>
                <p>No customer data available for the selected period.</p>
            </div>
        @endif
    </div>
</div>

<!-- Transaction Status Overview -->
<div class="chart-section">
    <div class="chart-header">
        <h5 class="chart-title">Transaction Status Overview</h5>
        <div class="chart-actions">
            <button type="button"
                onclick="document.getElementById('summaryModal-statusStats').classList.add('is-open')">
                <i class="bi bi-list-ul"></i> Summary
            </button>
            <button type="button"
                onclick="document.getElementById('suggestionsModal-statusStats').classList.add('is-open')">
                <i class="bi bi-lightbulb"></i> Suggestions
            </button>
        </div>
    </div>

    <div class="chart-container">
        @if ($statusStats->isNotEmpty())
            <canvas id="statusChart"></canvas>
        @else
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>No Status Data</h3>
                <p>No transaction status data available for the selected period.</p>
            </div>
        @endif
    </div>
</div>


<div id="suggestionsModal-customerRetention" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title"><i class="bi bi-lightbulb"></i> Customer Retention Suggestions</h5>
                <small>Ideas to improve customer loyalty and repeat business</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-customerRetention').classList.remove('is-open')">Close</button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['customerRetention']))
                    <div>
                        @foreach ($suggestions['customerRetention'] as $idx => $suggestion)
                            @php
                                $text = preg_replace_callback(
                                    '/\b(\d{4}-\d{2}-\d{2})\b/',
                                    function ($m) { 
                                        try { 
                                            return \Carbon\Carbon::parse($m[1])->format('F j Y'); 
                                        } catch (\Exception $e) { 
                                            return $m[1]; 
                                        } 
                                    }, 
                                    $suggestion
                                );
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <p>Implement customer retention tactics gradually. Monitor feedback and repeat visit rates for 4–6 weeks.</p>
                <div class="chart-actions">
                    <a href="{{ route('analytics') }}" class="action-link">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'customerRetention'
                    ]) }}" class="action-link">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>


<div id="suggestionsModal-statusStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title"><i class="bi bi-lightbulb"></i> Transaction Status Suggestions</h5>
                <small>Recommendations to reduce cancellations and improve throughput</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-statusStats').classList.remove('is-open')">Close</button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['statusStats']))
                    <div>
                        @foreach ($suggestions['statusStats'] as $idx => $suggestion)
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $suggestion }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <p>Start with quick wins: prioritize on-time pickups, audit refund flows, and add customer confirmations.</p>
                <div class="chart-actions">
                    <a href="{{ route('analytics') }}" class="action-link">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'statusStats'
                    ]) }}" class="action-link">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


     {{-- Revenue per Customer Section --}}
<div class="chart-section">
    <div class="chart-header">
        <h5 class="chart-title">Revenue per Customer</h5>
        <div class="chart-actions">
            <button type="button" onclick="document.getElementById('summaryModal-revenuePerCustomer').classList.add('is-open')">
                <i class="bi bi-list-ul"></i> Summary
            </button>
            <button type="button" onclick="document.getElementById('suggestionsModal-revenuePerCustomer').classList.add('is-open')">
                <i class="bi bi-lightbulb"></i> Suggestions
            </button>
        </div>
    </div>

    <div class="chart-container">
        @if ($revenuePerCustomer->isNotEmpty())
            <canvas id="revenuePerCustomerChart"></canvas>
        @else
            <div class="empty-state">
                <i class="fas fa-dollar-sign"></i>
                <h3>No Revenue Data</h3>
                <p>No revenue per customer data available for the selected period.</p>
            </div>
        @endif
    </div>
</div>

{{-- Suggestions Modal for Revenue per Customer --}}
<div id="suggestionsModal-revenuePerCustomer" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-lightbulb"></i>
                    Revenue per Customer Suggestions
                </h5>
                <p class="modal-subtitle">Tactics to increase customer lifetime value and spend</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-revenuePerCustomer').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['revenuePerCustomer']))
                    <div>
                        @foreach ($suggestions['revenuePerCustomer'] as $idx => $suggestion)
                            @php
                                $suggestionText = preg_replace_callback('/\b(\d{4}-\d{2}-\d{2})\b/', function ($m) {
                                    try {
                                        return \Carbon\Carbon::parse($m[1])->format('F j Y');
                                    } catch (\Exception $e) {
                                        return $m[1];
                                    }
                                }, $suggestion);
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ $suggestionText }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div class="how-to-act">
                <h6>How to act</h6>
                <p>Try targeted bundles, personalized offers for high-spend customers, and loyalty multipliers. Track uplift weekly and iterate.</p>
                <div class="modal-actions">
                    <a href="{{ route('analytics') }}">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'revenuePerCustomer'
                    ]) }}">
                        <i class="fas fa-download"></i> Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- Revenue Summary --}}
<div id="summaryModal-revenue" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-currency-dollar"></i>
                    Revenue Trends Summary
                </h5>
                <p class="modal-subtitle">Overview of key revenue KPIs and mini trend preview</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <a href="{{ route('analytics.export', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'revenue'
                ]) }}" ></a>

                <a href="{{ route('analytics.export-pdf', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'revenue'
                ]) }}"></a>

                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-revenue').classList.remove('is-open')">✕ Close</button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalSales = $revenueTrends->sum('total_sales');
                $totalOrders = $revenueTrends->sum('total_orders');
                $avgSales = $revenueTrends->avg('total_sales');
                $highest = data_get(optional($revenueTrends->sortByDesc('total_sales')->first()), 'total_sales', 0);
                $lowest = data_get(optional($revenueTrends->sortBy('total_sales')->first()), 'total_sales', 0);
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Sales</h4>
                    <div class="value">₱{{ number_format($totalSales ?? 0, 2) }}</div>
                    <div class="description">{{ $granularity === 'daily' ? 'Daily aggregation' : 'Monthly aggregation' }}</div>
                </div>

                <div class="summary-card">
                    <h4>Total Orders</h4>
                    <div class="value">{{ $totalOrders ?? 0 }}</div>
                    <div class="description">Orders in selected range</div>
                </div>

                <div class="summary-card">
                    <h4>Avg Sales / {{ ucfirst($granularity) }}</h4>
                    <div class="value">₱{{ number_format($avgSales ?? 0, 2) }}</div>
                    <div class="description">Average for the period</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Quick Insights</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Metric</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Highest</td>
                                <td>₱{{ number_format($highest, 2) }}</td>
                            </tr>
                            <tr>
                                <td>Lowest</td>
                                <td>₱{{ number_format($lowest, 2) }}</td>
                            </tr>
                            <tr>
                                <td>Data Points</td>
                                <td>{{ $revenueTrends->count() }}</td>
                            </tr>
                            <tr>
                                <td>Branch Focus</td>
                                <td>{{ $branchId ? \App\Models\Branch::find($branchId)->name ?? 'Selected Branch' : 'All Branches' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'revenue'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'revenue'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div style="margin-top:18px;">
                <div style="border-radius:12px;background:#fff;padding:12px;border:1px solid #eef2f7;">
                    <div style="font-size:0.95rem;color:#1e293b;font-weight:600;margin-bottom:8px;">Mini Trend</div>
                    <div id="summaryRevenueMiniChart" style="height:220px;background:#fbfbfd;border-radius:8px;padding:8px;display:flex;align-items:center;justify-content:center;">
                        <canvas id="miniRevenueSparkline" style="width:100%;height:100%;max-height:220px;"></canvas>
                    </div>
                    <div style="font-size:0.85rem;color:#64748b;margin-top:8px;">Mini trend: total sales over selected period</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service Summary -->
<div id="summaryModal-serviceStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-list-ul"></i>
                    Service Type Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for service performance</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-serviceStats').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalServiceTx = $serviceStats->sum('transaction_count');
                $topService = $serviceStats->sortByDesc('transaction_count')->first();
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Transactions</h4>
                    <div class="value">{{ $totalServiceTx }}</div>
                    <div class="description">All service transactions</div>
                </div>

                <div class="summary-card">
                    <h4>Top Service</h4>
                    <div class="value">{{ data_get($topService, 'serviceType.name', 'N/A') }}</div>
                    <div class="description">{{ data_get($topService, 'transaction_count', 0) }} transactions</div>
                </div>

                <div class="summary-card">
                    <h4>Unique Services</h4>
                    <div class="value">{{ $serviceStats->count() }}</div>
                    <div class="description">Different service types</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Services Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Service Type</th>
                                <th>Transactions</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($serviceStats->sortByDesc('transaction_count')->take(8) as $s)
                                <tr>
                                    <td>{{ data_get($s, 'serviceType.name', 'N/A') }}</td>
                                    <td>{{ data_get($s, 'transaction_count', 0) }}</td>
                                    <td>{{ $totalServiceTx > 0 ? round((data_get($s, 'transaction_count', 0) / $totalServiceTx) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'serviceStats'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'serviceStats'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- Branch Summary -->
<div id="summaryModal-branchStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-building"></i>
                    Branch Revenue Summary
                </h5>
                <p class="modal-subtitle">High-level KPIs for branch performance</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-branchStats').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalBranchRevenue = $branchStats->sum('total_revenue');
                $avgBranchRevenue = $branchStats->avg('total_revenue');
                $topBranch = $branchStats->sortByDesc('total_revenue')->first();
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Revenue</h4>
                    <div class="value">₱{{ number_format($totalBranchRevenue ?? 0, 2) }}</div>
                    <div class="description">All branches combined</div>
                </div>

                <div class="summary-card">
                    <h4>Top Branch</h4>
                    <div class="value">{{ data_get($topBranch, 'branch.name', data_get($topBranch, 'branch_name', 'N/A')) }}</div>
                    <div class="description">₱{{ number_format(data_get($topBranch, 'total_revenue', 0), 2) }}</div>
                </div>

                <div class="summary-card">
                    <h4>Average Branch</h4>
                    <div class="value">₱{{ number_format($avgBranchRevenue ?? 0, 2) }}</div>
                    <div class="description">Mean revenue per branch</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Branches Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Revenue</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalBranchRevenue ?: 1; @endphp
                            @foreach($branchStats->sortByDesc('total_revenue')->take(8) as $b)
                                <tr>
                                    <td>{{ data_get($b, 'branch.name', data_get($b, 'branch_name', 'N/A')) }}</td>
                                    <td>₱{{ number_format(data_get($b, 'total_revenue', 0), 2) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($b, 'total_revenue', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'branchStats'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'branchStats'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Customer Retention Summary -->
<div id="summaryModal-customerRetention" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-people"></i>
                    Customer Retention Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for customer retention</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-customerRetention').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalCustomers = $customerRetention['total_customers'] ?? 0;
                $repeatCustomersCount = $customerRetention['repeat_customers'] ?? 0;
                $retentionRate = $customerRetention['retention_rate'] ?? 0;
                $nonRepeat = max(0, $totalCustomers - $repeatCustomersCount);
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Customers</h4>
                    <div class="value">{{ number_format($totalCustomers) }}</div>
                    <div class="description">Customers in selected range</div>
                </div>

                <div class="summary-card">
                    <h4>Repeat Customers</h4>
                    <div class="value">{{ number_format($repeatCustomersCount) }}</div>
                    <div class="description">Customers with 2+ orders</div>
                </div>

                <div class="summary-card">
                    <h4>Retention Rate</h4>
                    <div class="value">{{ number_format($retentionRate, 1) }}%</div>
                    <div class="description">Percentage of repeat customers</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Retention Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Segment</th>
                                <th>Customers</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Repeat</td>
                                <td>{{ number_format($repeatCustomersCount) }}</td>
                                <td>{{ $totalCustomers > 0 ? round(($repeatCustomersCount / $totalCustomers) * 100, 1) : 0 }}%</td>
                            </tr>
                            <tr>
                                <td>Non-repeat</td>
                                <td>{{ number_format($nonRepeat) }}</td>
                                <td>{{ $totalCustomers > 0 ? round(($nonRepeat / $totalCustomers) * 100, 1) : 0 }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6 style="margin-top:12px;">Top Repeat Customers</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Transactions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($repeatCustomers->take(8) as $rc)
                                <tr>
                                    <td>{{ $rc->customer_name ?? 'Unknown' }}</td>
                                    <td>{{ $rc->phone ?? 'N/A' }}</td>
                                    <td>{{ $rc->tx_count ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'customerRetention'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'customerRetention'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Status Summary -->
<div id="summaryModal-statusStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-list-ul"></i>
                    Transaction Status Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for transaction status</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <a href="{{ route('analytics.export', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'statusStats'
                ]) }}" ></a>

                <a href="{{ route('analytics.export-pdf', [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'branch_id' => $branchId,
                    'granularity' => $granularity,
                    'service_limit' => $serviceLimit,
                    'section' => 'statusStats'
                ]) }}" ></a>

                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-statusStats').classList.remove('is-open')">✕ Close</button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalStatus = collect($statusStats)->sum('count');
                $canceled = collect($statusStats)->firstWhere('status', 'Canceled')['count'] ?? 0;
                $inProgress = collect($statusStats)->firstWhere('status', 'In Progress')['count'] ?? 0;
                $completed = collect($statusStats)->firstWhere('status', 'Completed')['count'] ?? 0;
                $topStatus = collect($statusStats)->sortByDesc('count')->first();
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Transactions</h4>
                    <div class="value">{{ $totalStatus }}</div>
                    <div class="description">All transaction statuses</div>
                </div>

                <div class="summary-card">
                    <h4>Top Status</h4>
                    <div class="value">{{ data_get($topStatus, 'status', 'N/A') }}</div>
                    <div class="description">{{ data_get($topStatus, 'count', 0) }} transactions</div>
                </div>

                <div class="summary-card">
                    <h4>Unique Statuses</h4>
                    <div class="value">{{ collect($statusStats)->count() }}</div>
                    <div class="description">Different status categories</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Status Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Transactions</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(collect($statusStats)->sortByDesc('count') as $s)
                                <tr>
                                    <td>{{ $s['status'] }}</td>
                                    <td>{{ $s['count'] }}</td>
                                    <td>{{ $totalStatus ? round($s['count'] / $totalStatus * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'statusStats'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'statusStats'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Revenue per Customer Summary -->
<div id="summaryModal-revenuePerCustomer" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-list-ul"></i>
                    Revenue per Customer Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for revenue per customer</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-revenuePerCustomer').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalRpc = $revenuePerCustomer->sum('revenue_per_customer');
                $avgRpc = $revenuePerCustomer->avg('revenue_per_customer') ?? 0;
                $topRpc = $revenuePerCustomer->sortByDesc('revenue_per_customer')->first();
                $uniqueBranches = $revenuePerCustomer->count();
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Average RPC</h4>
                    <div class="value">₱{{ number_format($avgRpc, 2) }}</div>
                    <div class="description">Average revenue per customer</div>
                </div>

                <div class="summary-card">
                    <h4>Top Branch</h4>
                    <div class="value">{{ data_get($topRpc, 'branch_name', 'N/A') }}</div>
                    <div class="description">₱{{ number_format(data_get($topRpc, 'revenue_per_customer', 0), 2) }}</div>
                </div>

                <div class="summary-card">
                    <h4>Unique Branches</h4>
                    <div class="value">{{ $uniqueBranches }}</div>
                    <div class="description">Branches in dataset</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Branches Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Revenue / Customer</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalRpc ?: 1; @endphp
                            @foreach($revenuePerCustomer->sortByDesc('revenue_per_customer')->take(8) as $r)
                                <tr>
                                    <td>{{ data_get($r, 'branch_name', 'N/A') }}</td>
                                    <td>₱{{ number_format(data_get($r, 'revenue_per_customer', 0), 2) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($r, 'revenue_per_customer', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'revenuePerCustomer'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'revenuePerCustomer'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Most Used Items Summary -->
<div id="summaryModal-mostUsedItems" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-box-seam"></i>
                    Most Used Inventory Items Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for inventory item usage</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-mostUsedItems').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalItemsUsed = $mostUsedItems->sum('total_quantity');
                $distinctItems = $mostUsedItems->count();
                $topItem = $mostUsedItems->sortByDesc('total_quantity')->first();
                $avgUsage = $mostUsedItems->avg('total_quantity');
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Usage</h4>
                    <div class="value">{{ number_format($totalItemsUsed) }}</div>
                    <div class="description">All items consumed</div>
                </div>

                <div class="summary-card">
                    <h4>Top Item</h4>
                    <div class="value">{{ data_get($topItem, 'label', 'N/A') }}</div>
                    <div class="description">{{ number_format(data_get($topItem, 'total_quantity', 0)) }} units used</div>
                </div>

                <div class="summary-card">
                    <h4>Distinct Items</h4>
                    <div class="value">{{ $distinctItems }}</div>
                    <div class="description">Average usage: {{ number_format($avgUsage, 1) }}</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Items Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity Used</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalItemsUsed ?: 1; @endphp
                            @foreach($mostUsedItems->sortByDesc('total_quantity')->take(8) as $item)
                                <tr>
                                    <td>{{ data_get($item, 'label', 'N/A') }}</td>
                                    <td>{{ number_format(data_get($item, 'total_quantity', 0)) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($item, 'total_quantity', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'mostUsedItems'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'mostUsedItems'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Canceled Transactions Summary -->
<div id="summaryModal-canceledTransactions" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-x-circle"></i>
                    Canceled Transactions Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for transaction cancellations</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-canceledTransactions').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $totalCanceled = collect($canceledTransactions)->sum('transaction_count');
                $topCanceledBranch = collect($canceledTransactions)->sortByDesc('transaction_count')->first();
                $canceledRate = ($revenueTrends->sum('total_orders') ?? 0) > 0
                    ? round($totalCanceled / ($revenueTrends->sum('total_orders') ?? 1) * 100, 2)
                    : 0;
                $avgCancellations = collect($canceledTransactions)->avg('transaction_count');
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Canceled</h4>
                    <div class="value">{{ number_format($totalCanceled) }}</div>
                    <div class="description">{{ number_format($canceledRate, 1) }}% of all orders</div>
                </div>

                <div class="summary-card">
                    <h4>Top Branch</h4>
                    <div class="value">{{ data_get($topCanceledBranch, 'branch_name', 'N/A') }}</div>
                    <div class="description">{{ number_format(data_get($topCanceledBranch, 'transaction_count', 0)) }} cancellations</div>
                </div>

                <div class="summary-card">
                    <h4>Average per Branch</h4>
                    <div class="value">{{ number_format($avgCancellations, 1) }}</div>
                    <div class="description">Mean cancellations/branch</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Cancellations by Branch</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Cancellations</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalCanceled ?: 1; @endphp
                            @foreach(collect($canceledTransactions)->sortByDesc('transaction_count')->take(8) as $b)
                                <tr>
                                    <td>{{ data_get($b, 'branch_name', 'N/A') }}</td>
                                    <td>{{ number_format(data_get($b, 'transaction_count', 0)) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($b, 'transaction_count', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'canceledTransactions'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'canceledTransactions'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loyalty Points Summary -->
<div id="summaryModal-loyaltyPointsStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-star"></i>
                    Loyalty Points Summary
                </h5>
                <p class="modal-subtitle">High-level metrics for customer loyalty performance</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('summaryModal-loyaltyPointsStats').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            @php
                $lpCollection = collect($loyaltyPointsStats);
                $totalLP = $lpCollection->sum('loyalty_points');
                $topLP = $lpCollection->sortByDesc('loyalty_points')->first();
                $avgLP = $lpCollection->count() ? round($lpCollection->avg('loyalty_points'), 2) : 0;
            @endphp

            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Total Points</h4>
                    <div class="value">{{ number_format($totalLP) }}</div>
                    <div class="description">All loyalty points</div>
                </div>

                <div class="summary-card">
                    <h4>Top Customer</h4>
                    <div class="value">{{ data_get($topLP, 'label', 'N/A') }}</div>
                    <div class="description">{{ number_format(data_get($topLP, 'loyalty_points', 0)) }} points</div>
                </div>

                <div class="summary-card">
                    <h4>Average Points</h4>
                    <div class="value">{{ number_format($avgLP, 1) }}</div>
                    <div class="description">Mean points per customer</div>
                </div>
            </div>

            <div class="how-to-act">
                <h6>Top Customers Breakdown</h6>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Points</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = $totalLP ?: 1; @endphp
                            @foreach($lpCollection->sortByDesc('loyalty_points')->take(8) as $cust)
                                <tr>
                                    <td>{{ data_get($cust, 'label', 'N/A') }}</td>
                                    <td>{{ number_format(data_get($cust, 'loyalty_points', 0)) }}</td>
                                    <td>{{ $total > 0 ? round((data_get($cust, 'loyalty_points', 0) / $total) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-actions">
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'loyaltyPointsStats'
                    ]) }}">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                    <a href="{{ route('analytics.export-pdf', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'branch_id' => $branchId,
                        'granularity' => $granularity,
                        'service_limit' => $serviceLimit,
                        'section' => 'loyaltyPointsStats'
                    ]) }}">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Top Inventory Items Section -->
<div class="chart-section">
            <div class="chart-header">
                <h5 class="chart-title">Top Inventory Items Used</h5>
                <div class="chart-actions">
                    <button type="button" onclick="document.getElementById('summaryModal-mostUsedItems').classList.add('is-open')">
                        <i class="bi bi-list-ul"></i> Summary
                    </button>
                    <button type="button" onclick="document.getElementById('suggestionsModal-mostUsedItems').classList.add('is-open')">
                        <i class="bi bi-lightbulb"></i> Suggestions
                    </button>
                </div>
            </div>

            <div class="chart-container">
                @if ($mostUsedItems->isNotEmpty())
                    <canvas id="mostUsedItemsChart"></canvas>
                @else
                    <div class="empty-state">
                        <i class="fas fa-boxes"></i>
                        <h3>No Inventory Data</h3>
                        <p>No inventory usage data available for the selected period.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Canceled Transactions Section -->
        <div class="chart-section">
            <div class="chart-header">
                <h5 class="chart-title">Canceled Transactions by Branch</h5>
                <div class="chart-actions">
                    <button type="button" onclick="document.getElementById('summaryModal-canceledTransactions').classList.add('is-open')">
                        <i class="bi bi-list-ul"></i> Summary
                    </button>
                    <button type="button" onclick="document.getElementById('suggestionsModal-canceledTransactions').classList.add('is-open')">
                        <i class="bi bi-lightbulb"></i> Suggestions
                    </button>
                </div>
            </div>

            <div class="chart-container">
                @if ($canceledTransactions->isNotEmpty())
                    <canvas id="canceledTransactionsChart"></canvas>
                @else
                    <div class="empty-state">
                        <i class="fas fa-times-circle"></i>
                        <h3>No Canceled Transactions</h3>
                        <p>No canceled transactions found for the selected period or branch.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Suggestions Modals -->

<!-- Top Inventory Items Suggestions Modal -->
<div id="suggestionsModal-mostUsedItems" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-lightbulb"></i>
                    Top Inventory Items Suggestions
                </h5>
                <p class="modal-subtitle">Actionable inventory and stocking recommendations</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-mostUsedItems').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @if (!empty($suggestions['mostUsedItems']))
                    <div>
                        @foreach ($suggestions['mostUsedItems'] as $idx => $suggestion)
                            @php
                                $suggestionText = preg_replace_callback('/\b(\d{4}-\d{2}-\d{2})\b/', function ($m) {
                                    try {
                                        return \Carbon\Carbon::parse($m[1])->format('F j Y');
                                    } catch (\Exception $e) {
                                        return $m[1];
                                    }
                                }, strip_tags($suggestion));
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{{ Str::limit($suggestionText, 300) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available at the moment.</p>
                    </div>
                @endif
            </div>

            <div class="how-to-act">
                <h6>How to act</h6>
                <p>Review these suggestions and prioritize reorders or alternative sourcing for high-usage items. Monitor consumption weekly.</p>
                <div class="modal-actions">
                    <a href="{{ route('analytics') }}">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'mostUsedItems'
                    ]) }}">
                        <i class="fas fa-download"></i> Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Canceled Transactions Suggestions Modal -->
<div id="suggestionsModal-canceledTransactions" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">
                    <i class="bi bi-lightbulb"></i>
                    Canceled Transactions Suggestions
                </h5>
                <p class="modal-subtitle">Practical next steps to reduce cancellations</p>
                <small style="color: #64748b; font-size: 0.85rem;">{{ $startDate->format('F j Y') }} — {{ $endDate->format('F j Y') }}</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-canceledTransactions').classList.remove('is-open')">
                    ✕ Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @php $ctSuggestions = $suggestions['canceledTransactions'] ?? []; @endphp

                @if(empty($ctSuggestions))
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available for this period.</p>
                    </div>
                @else
                    <div>
                        @foreach($ctSuggestions as $idx => $s)
                            @php
                                $human = preg_replace_callback('/(\d{4}-\d{2}-\d{2})/', function($m){
                                    try { return \Carbon\Carbon::parse($m[1])->format('F j, Y'); } catch(\Exception $e) { return $m[1]; }
                                }, strip_tags($s));
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <div>{!! nl2br(e($human)) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="how-to-act">
                <h6>How to act</h6>
                <p>Contact customers for feedback, offer flexible rescheduling, and provide incentives for rebooking. Track cancellation reasons and address recurring issues.</p>
                <div class="modal-actions">
                    <a href="{{ route('analytics') }}">
                        <i class="fas fa-chart-line"></i> Open Analytics
                    </a>
                    <a href="{{ route('analytics.export', [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'section' => 'canceledTransactions'
                    ]) }}">
                        <i class="fas fa-download"></i> Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



    <div class="chart-section">
        <!-- Top Customers by Loyalty Points (Left) -->
        <div>
            <div class="chart-header">
                <h5 class="chart-title">Top Customers by Loyalty Points</h5>
                <div class="chart-actions">
                    <button type="button"
                        onclick="document.getElementById('summaryModal-loyaltyPointsStats').classList.add('is-open')">
                        <i class="bi bi-list-ul"></i> Summary
                    </button>
                    <button type="button"
                        onclick="document.getElementById('suggestionsModal-loyaltyPointsStats').classList.add('is-open')">
                        <i class="bi bi-lightbulb"></i> Suggestions
                    </button>
                </div>
            </div>

            <div class="chart-container">
                @if ($loyaltyPointsStats->isNotEmpty())
                    <canvas id="loyaltyPointsChart"></canvas>
                @else
                    <div class="empty-state">
                        <i class="fas fa-star"></i>
                        <h3>No Loyalty Data</h3>
                        <p>No loyalty points data available for the selected period.</p>
                    </div>
                @endif
            </div>
        </div>

       <!-- Valued Repeat Customers (Right) -->
    <div class="chart-section">
        <div class="chart-header">
            <div>
                <h5 class="mb-0">Valued Repeat Customers</h5>
                <small class="text-muted">Top customers by repeat transactions</small>
            </div>

            <div class="chart-actions">
                <button type="button"
                    onclick="document.getElementById('suggestionsModal-repeatCustomers').classList.add('is-open')">
                    <i class="bi bi-lightbulb"></i> Suggestions
                </button>
            </div>
        </div>

        <div class="chart-body mt-3">
            @if($repeatCustomers->count())
                <div id="repeatCustomersContainer">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                        <thead>
                            <tr>
                                <th class="w-50">Customer</th>
                                <th>Phone</th>
                                <th>Branch</th>
                                <th class="col-tx-count">Repeat Tx</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- sort repeat customers by tx_count desc for display only --}}
                            @foreach($repeatCustomers as $customer)
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:0.75rem">
                                            <div style="width:40px; height:40px; border-radius:8px; background:#eef2ff; display:flex; align-items:center; justify-content:center; font-weight:700; color:#4338ca">{{ strtoupper(substr($customer->customer_name,0,1) ?? 'U') }}</div>
                                            <div>
                                                <div style="font-weight:700">{{ Str::limit($customer->customer_name, 30) }}</div>
                                                <div class="small text-muted">{{ $customer->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small text-muted">{{ $customer->phone }}</td>
                                    <td class="small text-muted">{{ $customer->branch_name }}</td>
                                    <td>
                                        <span class="badge" style="background:linear-gradient(90deg,#667eea,#764ba2); color:white">{{ $customer->tx_count }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div class="d-flex justify-content-end mt-2 repeat-pagination">
                        {{-- pagination links for repeat customers --}}
                        {{ $repeatCustomers->appends(request()->except('repeat_page'))->links() }}
                    </div>
                </div>
                <div id="repeatCustomersLoading" style="display:none; text-align:center; padding:0.75rem;">
                    <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                </div>
            @else
                <div class="empty-state text-center py-4">
                    <p class="text-muted mb-0">No repeat customers found.</p>
                </div>
            @endif
        </div>
    </div>

    </div>
</div>


<!-- Loyalty Points Suggestions Modal -->
<div id="suggestionsModal-loyaltyPointsStats" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">Loyalty Points Suggestions</h5>
                <small>Ideas to increase engagement and reward high-value customers</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-loyaltyPointsStats').classList.remove('is-open')">
                    Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @php $lpSuggestions = $suggestions['loyaltyPointsStats'] ?? []; @endphp
                @if(empty($lpSuggestions))
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available for this period.</p>
                    </div>
                @else
                    <div>
                        @foreach($lpSuggestions as $i => $s)
                            @php
                                $human = preg_replace_callback('/(\d{4}-\d{2}-\d{2})/', function($m){
                                    try { return \Carbon\Carbon::parse($m[1])->format('F j, Y'); } 
                                    catch(\Exception $e) { return $m[1]; }
                                }, $s);
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $i + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $i + 1 }}</h4>
                                    <p>{!! nl2br(e($human)) !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <ul>
                    <li>Create targeted bonus points campaigns for top 10 customers.</li>
                    <li>Introduce point multipliers on slow days to drive traffic.</li>
                    <li>Offer limited-time rewards for rebooking within 7 days.</li>
                </ul>
                <div class="chart-actions">
                    <a href="{{ route('analytics') }}">Open Analytics</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Repeat Customers Suggestions Modal -->
<div id="suggestionsModal-repeatCustomers" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title">Repeat Customers Suggestions</h5>
                <small>Opportunities to engage repeat customers and increase LTV</small>
            </div>
            <div>
                <button type="button" class="modal-close" onclick="document.getElementById('suggestionsModal-repeatCustomers').classList.remove('is-open')">
                    Close
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div>
                @php $rcSuggestions = $suggestions['repeatCustomers'] ?? []; @endphp
                @if(empty($rcSuggestions))
                    <div class="empty-state">
                        <i class="bi bi-lightbulb"></i>
                        <h3>No Suggestions</h3>
                        <p>No suggestions available for this period.</p>
                    </div>
                @else
                    <div>
                        @foreach($rcSuggestions as $idx => $s)
                            @php
                                $human = preg_replace_callback('/(\d{4}-\d{2}-\d{2})/', function($m){
                                    try { return \Carbon\Carbon::parse($m[1])->format('F j, Y'); } 
                                    catch(\Exception $e) { return $m[1]; }
                                }, $s);
                            @endphp
                            <div class="suggestion-item">
                                <div class="suggestion-number">{{ $idx + 1 }}</div>
                                <div class="suggestion-content">
                                    <h4>Suggestion {{ $idx + 1 }}</h4>
                                    <p>{!! nl2br(e($human)) !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h6>How to act</h6>
                <ul>
                    <li>Send personalized rebooking reminders to repeat customers.</li>
                    <li>Offer loyalty bundles tied to frequency (e.g., every 5th order discount).</li>
                    <li>Use push/SMS nudges with exclusive time-limited offers.</li>
                </ul>
                <div class="chart-actions">
                    <a href="{{ route('analytics') }}">Open Analytics</a>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

<script>
    (function(){
        function initRepeatPagination() {
            const container = document.getElementById('repeatCustomersContainer');
            if (!container) return;

            document.addEventListener('click', function(e){
                const link = e.target.closest('.repeat-pagination a');
                if (!link) return;
                e.preventDefault();
                const url = link.href;
                if (!url) return;

                const loading = document.getElementById('repeatCustomersLoading');
                if (loading) loading.style.display = 'block';

                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(resp => { if (!resp.ok) throw new Error('Network response was not ok'); return resp.text(); })
                    .then(html => {
                        const tmp = document.createElement('div'); tmp.innerHTML = html;
                        const newContainer = tmp.querySelector('#repeatCustomersContainer');
                        const newPagination = tmp.querySelector('.repeat-pagination');
                        if (newContainer) container.innerHTML = newContainer.innerHTML;
                        const oldPag = document.querySelector('.repeat-pagination');
                        if (oldPag && newPagination) oldPag.innerHTML = newPagination.innerHTML;
                        try { history.pushState(null, '', url); } catch (e) {}
                    })
                    .catch(err => console.error('Error loading repeat customers page:', err))
                    .finally(() => { if (loading) loading.style.display = 'none'; });
            });

            window.addEventListener('popstate', function(){
                const url = location.href;
                const loading = document.getElementById('repeatCustomersLoading');
                if (loading) loading.style.display = 'block';
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => r.text())
                    .then(html => {
                        const tmp = document.createElement('div'); tmp.innerHTML = html;
                        const newContainer = tmp.querySelector('#repeatCustomersContainer');
                        const newPagination = tmp.querySelector('.repeat-pagination');
                        const container = document.getElementById('repeatCustomersContainer');
                        if (container && newContainer) container.innerHTML = newContainer.innerHTML;
                        const oldPag = document.querySelector('.repeat-pagination');
                        if (oldPag && newPagination) oldPag.innerHTML = newPagination.innerHTML;
                    })
                    .catch(e => console.error(e))
                    .finally(() => { if (loading) loading.style.display = 'none'; });
            });
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initRepeatPagination); else initRepeatPagination();
    })();
</script>


@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Enhanced Chart.js configuration
Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
Chart.defaults.font.size = 13;
Chart.defaults.color = '#475569';
Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.padding = 20;
Chart.defaults.animation.duration = 2000;
Chart.defaults.animation.easing = 'easeInOutQuart';
Chart.defaults.interaction.intersect = false;
Chart.defaults.interaction.mode = 'index';

// Revenue Trends Chart
document.addEventListener('DOMContentLoaded', function() {
    console.log('Analytics page loaded, initializing charts...');
    
    // Debug: Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded!');
        return;
    }
    
    console.log('Chart.js version:', Chart.version);
    
    // Enhanced Multi-Series Revenue Trends Chart
const revenueCanvas = document.getElementById('revenueTrendsChart');
console.log('Revenue chart canvas found:', !!revenueCanvas);

if (revenueCanvas) {
    try {
        // ======== Data Preparation ========
        const labels = {!! json_encode($revenueTrends->pluck($granularity)->map(function($d) use ($granularity) {
            return \Carbon\Carbon::parse($d)->format($granularity === 'monthly' ? 'M Y' : 'M j');
        })) !!};
        const revenueData = {!! json_encode($revenueTrends->pluck('total_sales')) !!};
        const ordersData = {!! json_encode($revenueTrends->pluck('total_orders')) !!};

    // Expose revenue trend data globally so branch comparison can reuse it
    // Also expose raw (unformatted) period keys and granularity so branch series can be aligned
    const rawPeriods = {!! json_encode($revenueTrends->pluck($granularity)) !!};
    const gran = '{!! $granularity !!}';
    try { window._revenueTrend = { labels: labels, rawPeriods: rawPeriods, revenue: revenueData, orders: ordersData, granularity: gran }; } catch (e) { /* ignore */ }

        // Calculate Average Order Value safely
        const avgOrderValue = revenueData.map((r, i) => {
            const o = ordersData[i] || 0;
            return o > 0 ? +(r / o).toFixed(2) : 0;
        });

        // Simple Moving Average helper
        function movingAverage(arr, window = 7) {
            return arr.map((_, i) => {
                const start = Math.max(0, i - window + 1);
                const slice = arr.slice(start, i + 1);
                const avg = slice.reduce((a, b) => a + (Number(b) || 0), 0) / slice.length;
                return +avg.toFixed(2);
            });
        }

        const revenueMA = movingAverage(revenueData, 7);

        // ======== Canvas Setup ========
        revenueCanvas.style.maxHeight = '420px';
        revenueCanvas.style.height = '420px';
        const ctx = revenueCanvas.getContext('2d');

        // Create dynamic gradient for Revenue area
        const gradient = ctx.createLinearGradient(0, 0, 0, revenueCanvas.height);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.25)');
        gradient.addColorStop(1, 'rgba(102, 126, 234, 0.03)');

        // ======== Clean up old chart if any ========
        if (window.revenueChart instanceof Chart) {
            window.revenueChart.destroy();
        }

        // ======== Chart Creation ========
        window.revenueChart = new Chart(ctx, {
            type: 'bar', // Base type
            data: {
                labels,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Orders',
                        data: ordersData,
                        backgroundColor: 'rgba(37, 99, 235, 0.18)',
                        borderColor: 'rgba(37, 99, 235, 0.5)',
                        borderWidth: 1,
                        yAxisID: 'yOrders',
                        order: 3,
                        borderRadius: 4,
                        hoverBackgroundColor: 'rgba(37, 99, 235, 0.28)',
                    },
                    {
                        type: 'line',
                        label: 'Revenue',
                        data: revenueData,
                        borderColor: '#6366f1',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3.5,
                        pointHoverRadius: 6,
                        pointHoverBorderWidth: 2,
                        yAxisID: 'yRevenue',
                        order: 1,
                    },
                    {
                        type: 'line',
                        label: 'Avg Order Value',
                        data: avgOrderValue,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        borderDash: [6, 4],
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        yAxisID: 'yRevenue',
                        order: 2,
                    },
                    {
                        type: 'line',
                        label: '7-day MA (Revenue)',
                        data: revenueMA,
                        borderColor: '#f97316',
                        borderDash: [4, 3],
                        borderWidth: 2,
                        pointRadius: 0,
                        tension: 0.3,
                        yAxisID: 'yRevenue',
                        order: 0,
                    },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart',
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            padding: 14,
                            font: { size: 13, family: 'Inter, sans-serif' }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.95)',
                        titleColor: '#fff',
                        bodyColor: '#f1f5f9',
                        borderColor: '#6366f1',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            title: items => items[0].label,
                            label: context => {
                                const label = context.dataset.label;
                                const value = context.raw || 0;
                                const formatted = Number(value).toLocaleString('en-PH');
                                if (label.includes('Revenue') || label.includes('Value'))
                                    return `${label}: ₱${formatted}`;
                                if (label === 'Orders')
                                    return `${label}: ${formatted}`;
                                return `${label}: ${value}`;
                            }
                        }
                    }
                },
                scales: {
                    yRevenue: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: 'rgba(241,245,249,0.8)' },
                        ticks: {
                            callback: v => '₱' + Number(v).toLocaleString(),
                            font: { size: 12 }
                        },
                        title: { display: true, text: 'Revenue (₱)', color: '#4b5563' }
                    },
                    yOrders: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: {
                            callback: v => Number(v).toLocaleString(),
                            font: { size: 12 }
                        },
                        title: { display: true, text: 'Orders', color: '#4b5563' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxRotation: 0,
                            font: { size: 12 },
                        }
                    }
                },
                elements: {
                    point: {
                        hoverRadius: 6,
                        borderWidth: 2
                    },
                    line: {
                        borderJoinStyle: 'round'
                    }
                }
            }
        });
    } catch (err) {
        console.error('Error creating enhanced revenue chart:', err);
    }
}


   // Service Chart
const serviceCtx = document.getElementById('serviceChart');
if (serviceCtx) {
  try {
    const serviceChart = new Chart(serviceCtx, {
      type: 'bar', // changed from 'doughnut' → 'bar'
      data: {
        labels: {!! json_encode($serviceStats->pluck('serviceType.name')) !!},
        datasets: [{
          label: 'Transactions',
          data: {!! json_encode($serviceStats->pluck('transaction_count')) !!},
          backgroundColor: [
            '#667eea',
            '#764ba2',
            '#f093fb',
            '#f5576c',
            '#4facfe',
            '#00f2fe',
            '#43e97b',
            '#38f9d7',
            '#ff9a9e',
            '#a8edea',
            '#d299c2',
            '#ffecd2'
          ],
          borderWidth: 2,
          borderColor: '#ffffff',
          hoverBorderWidth: 3,
          hoverBorderColor: '#111827',
          borderRadius: 8, // rounded bars
          barThickness: 35
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
          duration: 1000,
          easing: 'easeOutQuart'
        },
        plugins: {
          legend: {
            display: false // optional, hides top legend
          },
          tooltip: {
            backgroundColor: 'rgba(17, 24, 39, 0.95)',
            titleColor: '#ffffff',
            bodyColor: '#ffffff',
            borderColor: '#667eea',
            borderWidth: 2,
            cornerRadius: 12,
            displayColors: true,
            titleFont: {
              size: 14,
              weight: '600'
            },
            bodyFont: {
              size: 13
            },
            padding: 16,
            callbacks: {
              label: function(context) {
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const percentage = ((context.parsed.y / total) * 100).toFixed(1);
                return [
                  `Transactions: ${context.parsed.y}`,
                  `Percentage: ${percentage}%`,
                  `Total Share: ${total} transactions`
                ];
              }
            }
          }
        },
        scales: {
          x: {
            ticks: {
              color: '#374151',
              font: {
                size: 13,
                weight: '600'
              }
            },
            grid: {
              display: false
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              color: '#374151',
              font: {
                size: 13
              }
            },
            grid: {
              color: 'rgba(0,0,0,0.05)'
            },
            title: {
              display: true,
              text: 'Transaction Count',
              color: '#374151',
              font: {
                size: 14,
                weight: 'bold'
              }
            }
          }
        },
        onClick: function (event, elements) {
          if (elements.length > 0) {
            const index = elements[0].index;
            const dataset = this.data.datasets[0];
            const total = dataset.data.reduce((a, b) => a + b, 0);
            const value = dataset.data[index];
            const percentage = ((value / total) * 100).toFixed(1);
            console.log(`Clicked on: ${this.data.labels[index]} (${percentage}%)`);
          }
        }
      }
    });
  } catch (error) {
    console.error('Error creating service chart:', error);
  }
}


    // Branch Revenue Chart
    const branchCtx = document.getElementById('branchRevenueChart');
    if (branchCtx) {
        try {
            new Chart(branchCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($branchStats->pluck('branch.name')) !!},
                    datasets: [{
                        label: 'Revenue',
                        data: {!! json_encode($branchStats->pluck('total_revenue')) !!},
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(118, 75, 162, 0.8)',
                            'rgba(240, 147, 251, 0.8)',
                            'rgba(245, 87, 108, 0.8)',
                            'rgba(79, 172, 254, 0.8)',
                            'rgba(0, 242, 254, 0.8)',
                            'rgba(67, 233, 123, 0.8)',
                            'rgba(56, 249, 215, 0.8)'
                        ],
                        borderColor: [
                            '#667eea',
                            '#764ba2',
                            '#f093fb',
                            '#f5576c',
                            '#4facfe',
                            '#00f2fe',
                            '#43e97b',
                            '#38f9d7'
                        ],
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: [
                            'rgba(102, 126, 234, 1)',
                            'rgba(118, 75, 162, 1)',
                            'rgba(240, 147, 251, 1)',
                            'rgba(245, 87, 108, 1)',
                            'rgba(79, 172, 254, 1)',
                            'rgba(0, 242, 254, 1)',
                            'rgba(67, 233, 123, 1)',
                            'rgba(56, 249, 215, 1)'
                        ],
                        hoverBorderWidth: 3,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4,
                        shadowBlur: 8,
                        shadowColor: 'rgba(0, 0, 0, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#667eea',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: ₱' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 0.8)',
                                lineWidth: 1,
                                drawBorder: false
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                },
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12,
                                maxRotation: 45,
                                minRotation: 0
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating branch revenue chart:', error);
        }
    }

    // Customer Retention Chart
    const retentionCtx = document.getElementById('customerRetentionChart');
    if (retentionCtx) {
        try {
            const retentionData = {!! json_encode($customerRetention) !!};
            new Chart(retentionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Repeat Customers', 'New Customers'],
                    datasets: [{
                        data: [
                            retentionData.repeat_customers || 0,
                            (retentionData.total_customers || 0) - (retentionData.repeat_customers || 0)
                        ],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(226, 232, 240, 0.8)'
                        ],
                        borderColor: [
                            '#667eea',
                            '#cbd5e1'
                        ],
                        borderWidth: 4,
                        hoverBorderWidth: 6,
                        hoverBorderColor: '#ffffff',
                        cutout: '70%',
                        radius: '90%',
                        spacing: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 13,
                                    weight: '600'
                                },
                                color: '#374151',
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const dataset = data.datasets[0];
                                            const value = dataset.data[i];
                                            const total = dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
                                            return {
                                                text: `${label}: ${value} (${percentage}%)`,
                                                fillStyle: dataset.backgroundColor[i],
                                                strokeStyle: dataset.backgroundColor[i],
                                                lineWidth: 0,
                                                pointStyle: 'circle',
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#667eea',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : '0.0';
                                    return `${context.label}: ${context.parsed} customers (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating customer retention chart:', error);
        }
    }

    // Status Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        try {
            const statusData = {!! json_encode($statusStats) !!};
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: statusData.map(item => item.status),
                    datasets: [{
                        data: statusData.map(item => item.count),
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(107, 114, 128, 0.8)',
                            'rgba(99, 102, 241, 0.8)',
                            'rgba(168, 85, 247, 0.8)'
                        ],
                        borderColor: [
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#6b7280',
                            '#6366f1',
                            '#a855f7'
                        ],
                        borderWidth: 3,
                        hoverBorderWidth: 5,
                        hoverBorderColor: '#ffffff',
                        spacing: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 13,
                                    weight: '600'
                                },
                                color: '#374151',
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const dataset = data.datasets[0];
                                            const value = dataset.data[i];
                                            const total = dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
                                            return {
                                                text: `${label}: ${value} (${percentage}%)`,
                                                fillStyle: dataset.backgroundColor[i],
                                                strokeStyle: dataset.backgroundColor[i],
                                                lineWidth: 0,
                                                pointStyle: 'circle',
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#667eea',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : '0.0';
                                    return `${context.label}: ${context.parsed} transactions (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating status chart:', error);
        }
    }

    // Revenue Per Customer Chart
    const rpcCtx = document.getElementById('revenuePerCustomerChart');
    if (rpcCtx) {
        try {
            new Chart(rpcCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($revenuePerCustomer->pluck('branch_name')) !!},
                    datasets: [{
                        label: 'Revenue per Customer',
                        data: {!! json_encode($revenuePerCustomer->pluck('revenue_per_customer')) !!},
                        backgroundColor: [
                            'rgba(118, 75, 162, 0.8)',
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(240, 147, 251, 0.8)',
                            'rgba(245, 87, 108, 0.8)',
                            'rgba(79, 172, 254, 0.8)',
                            'rgba(0, 242, 254, 0.8)'
                        ],
                        borderColor: [
                            '#764ba2',
                            '#667eea',
                            '#f093fb',
                            '#f5576c',
                            '#4facfe',
                            '#00f2fe'
                        ],
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: [
                            'rgba(118, 75, 162, 1)',
                            'rgba(102, 126, 234, 1)',
                            'rgba(240, 147, 251, 1)',
                            'rgba(245, 87, 108, 1)',
                            'rgba(79, 172, 254, 1)',
                            'rgba(0, 242, 254, 1)'
                        ],
                        hoverBorderWidth: 3,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4,
                        shadowBlur: 8,
                        shadowColor: 'rgba(0, 0, 0, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#764ba2',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue per Customer: ₱' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 0.8)',
                                lineWidth: 1,
                                drawBorder: false
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                },
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12,
                                maxRotation: 45,
                                minRotation: 0
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating revenue per customer chart:', error);
        }
    }

    // Most Used Items Chart
    const itemsCtx = document.getElementById('mostUsedItemsChart');
    if (itemsCtx) {
        try {
            new Chart(itemsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($mostUsedItems->pluck('label')) !!},
                    datasets: [{
                        label: 'Quantity Used',
                        data: {!! json_encode($mostUsedItems->pluck('total_quantity')) !!},
                        backgroundColor: [
                            'rgba(79, 172, 254, 0.8)',
                            'rgba(0, 242, 254, 0.8)',
                            'rgba(67, 233, 123, 0.8)',
                            'rgba(56, 249, 215, 0.8)',
                            'rgba(255, 154, 158, 0.8)',
                            'rgba(168, 237, 234, 0.8)'
                        ],
                        borderColor: [
                            '#4facfe',
                            '#00f2fe',
                            '#43e97b',
                            '#38f9d7',
                            '#ff9a9e',
                            '#a8edea'
                        ],
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: [
                            'rgba(79, 172, 254, 1)',
                            'rgba(0, 242, 254, 1)',
                            'rgba(67, 233, 123, 1)',
                            'rgba(56, 249, 215, 1)',
                            'rgba(255, 154, 158, 1)',
                            'rgba(168, 237, 234, 1)'
                        ],
                        hoverBorderWidth: 3,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4,
                        shadowBlur: 8,
                        shadowColor: 'rgba(0, 0, 0, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#4facfe',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    return 'Quantity Used: ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 0.8)',
                                lineWidth: 1,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12,
                                maxRotation: 45,
                                minRotation: 0
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating most used items chart:', error);
        }
    }

    // Canceled Transactions Chart
    const canceledCtx = document.getElementById('canceledTransactionsChart');
    if (canceledCtx) {
        try {
            new Chart(canceledCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($canceledTransactions->pluck('branch_name')) !!},
                    datasets: [{
                        label: 'Canceled Transactions',
                        data: {!! json_encode($canceledTransactions->pluck('transaction_count')) !!},
                        backgroundColor: [
                            'rgba(245, 87, 108, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(220, 38, 38, 0.8)',
                            'rgba(185, 28, 28, 0.8)',
                            'rgba(153, 27, 27, 0.8)',
                            'rgba(127, 29, 29, 0.8)'
                        ],
                        borderColor: [
                            '#f5576c',
                            '#ef4444',
                            '#dc2626',
                            '#b91c1c',
                            '#991b1b',
                            '#7f1d1d'
                        ],
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: [
                            'rgba(245, 87, 108, 1)',
                            'rgba(239, 68, 68, 1)',
                            'rgba(220, 38, 38, 1)',
                            'rgba(185, 28, 28, 1)',
                            'rgba(153, 27, 27, 1)',
                            'rgba(127, 29, 29, 1)'
                        ],
                        hoverBorderWidth: 3,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4,
                        shadowBlur: 8,
                        shadowColor: 'rgba(0, 0, 0, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#f5576c',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    return 'Canceled Transactions: ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 0.8)',
                                lineWidth: 1,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12,
                                maxRotation: 45,
                                minRotation: 0
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating canceled transactions chart:', error);
        }
    }

    // Loyalty Points Chart
    const loyaltyCtx = document.getElementById('loyaltyPointsChart');
    if (loyaltyCtx) {
        try {
            new Chart(loyaltyCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($loyaltyPointsStats->pluck('label')) !!},
                    datasets: [{
                        label: 'Loyalty Points',
                        data: {!! json_encode($loyaltyPointsStats->pluck('loyalty_points')) !!},
                        backgroundColor: [
                            'rgba(67, 233, 123, 0.8)',
                            'rgba(56, 249, 215, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(5, 150, 105, 0.8)',
                            'rgba(4, 120, 87, 0.8)',
                            'rgba(6, 95, 70, 0.8)'
                        ],
                        borderColor: [
                            '#43e97b',
                            '#38f9d7',
                            '#10b981',
                            '#059669',
                            '#047857',
                            '#065f46'
                        ],
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: [
                            'rgba(67, 233, 123, 1)',
                            'rgba(56, 249, 215, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(5, 150, 105, 1)',
                            'rgba(4, 120, 87, 1)',
                            'rgba(6, 95, 70, 1)'
                        ],
                        hoverBorderWidth: 3,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4,
                        shadowBlur: 8,
                        shadowColor: 'rgba(0, 0, 0, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#43e97b',
                            borderWidth: 2,
                            cornerRadius: 12,
                            displayColors: true,
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 16,
                            callbacks: {
                                label: function(context) {
                                    return 'Loyalty Points: ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 0.8)',
                                lineWidth: 1,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#64748b',
                                padding: 12,
                                maxRotation: 45,
                                minRotation: 0
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        } catch (error) {
            console.error('Error creating loyalty points chart:', error);
        }
    }

    // Branch Revenue Trends Chart (for comparison)
    const branchTrendsCtx = document.getElementById('branchRevenueTrendsChart');
    if (branchTrendsCtx) {
        try {
            // Prepare branch datasets
            const branchStats = {!! json_encode($branchStats) !!};
            const dates = {!! json_encode($revenueTrends->pluck($granularity)->map(function($date) use ($granularity) {
                return \Carbon\Carbon::parse($date)->format($granularity === 'monthly' ? 'M Y' : 'M j');
            })) !!};
            
            // Create datasets for each branch with enhanced styling
            const branchDatasets = [];
            const colors = [
                { main: '#667eea', gradient: ['rgba(102, 126, 234, 0.2)', 'rgba(102, 126, 234, 0.05)'] },
                { main: '#764ba2', gradient: ['rgba(118, 75, 162, 0.2)', 'rgba(118, 75, 162, 0.05)'] },
                { main: '#f093fb', gradient: ['rgba(240, 147, 251, 0.2)', 'rgba(240, 147, 251, 0.05)'] },
                { main: '#f5576c', gradient: ['rgba(245, 87, 108, 0.2)', 'rgba(245, 87, 108, 0.05)'] },
                { main: '#4facfe', gradient: ['rgba(79, 172, 254, 0.2)', 'rgba(79, 172, 254, 0.05)'] },
                { main: '#00f2fe', gradient: ['rgba(0, 242, 254, 0.2)', 'rgba(0, 242, 254, 0.05)'] },
                { main: '#43e97b', gradient: ['rgba(67, 233, 123, 0.2)', 'rgba(67, 233, 123, 0.05)'] }
            ];
            
            branchStats.forEach((branch, index) => {
                const color = colors[index % colors.length];
                const gradient = branchTrendsCtx.getContext('2d').createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, color.gradient[0]);
                gradient.addColorStop(1, color.gradient[1]);
                
                branchDatasets.push({
                    label: branch.branch?.name || `Branch ${index + 1}`,
                    data: (branch.revenue_trends || []).map(trend => (trend && trend.total_sales) ? trend.total_sales : 0),
                    borderColor: color.main,
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: color.main,
                    pointBorderWidth: 2,
                    pointHoverBackgroundColor: color.main,
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                    order: index
                });
            });

            // Use branch revenue trends provided by the controller (includes per-branch time series)
            const branchRevenueTrends = {!! json_encode($branchRevenueTrends ?? []) !!};

            // Expose raw data and provide a (re)create function for the branch comparison chart.
            // Chart.js can have trouble rendering when the canvas is created while hidden; this function
            // allows (re)creating the chart after the canvas is shown.
            window._branchChartRaw = { dates: dates, branchStats: branchRevenueTrends, colors: colors };

            window.createBranchComparisonChart = function() {
                try {
                    // If a chart already exists, destroy it first
                    if (window.branchComparisonChart instanceof Chart) {
                        try { window.branchComparisonChart.destroy(); } catch (e) { /* ignore */ }
                    }

                    const raw = window._branchChartRaw || {};
                    const rawDates = raw.dates || dates;
                    const rawBranchStats = raw.branchStats || branchRevenueTrends || [];
                    const rawColors = raw.colors || colors;
                    const ctx = branchTrendsCtx.getContext('2d');

                    const rebuiltDatasets = [];

                    // Optionally prepend a Total revenue line if we have revenue series
                    const globalRevenue = (window._revenueTrend && Array.isArray(window._revenueTrend.revenue)) ? window._revenueTrend.revenue : null;
                    if (globalRevenue && globalRevenue.length > 0) {
                        rebuiltDatasets.push({
                            label: 'Total revenue',
                            data: globalRevenue,
                            borderColor: '#111827',
                            backgroundColor: 'rgba(17,24,39,0.06)',
                            borderWidth: 3.5,
                            fill: false,
                            tension: 0.25,
                            pointRadius: 2.5,
                            pointHoverRadius: 6,
                            order: -1
                        });
                    }

                    rawBranchStats.forEach((branch, index) => {
                        const color = rawColors[index % rawColors.length];
                        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                        gradient.addColorStop(0, color.gradient[0]);
                        gradient.addColorStop(1, color.gradient[1]);
                        // `branch` structure from controller: { branch_name, data: [{ <granularity>: period, total_sales, total_orders }, ...] }
                        const branchLabel = branch.branch_name || (branch.branch && branch.branch.name) || `Branch ${index + 1}`;

                        // Build a lookup of period -> total_sales for this branch
                        const lookup = {};
                        (branch.data || []).forEach(item => {
                            // item may contain the granularity key (e.g., 'date' or 'month')
                            const key = item[window._revenueTrend?.granularity] ?? item.date ?? item.month ?? null;
                            if (key !== null) lookup[key] = (item.total_sales || 0);
                        });

                        // Map rawPeriods (server-side period keys) to values (or 0 if missing)
                        const series = (window._revenueTrend?.rawPeriods || rawDates || []).map(p => lookup[p] ?? 0);

                        rebuiltDatasets.push({
                            label: branchLabel,
                            data: series,
                            borderColor: color.main,
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4,
                            pointHoverRadius: 8,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: color.main,
                            pointBorderWidth: 2,
                            pointHoverBackgroundColor: color.main,
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                            order: index
                        });
                    });

                    window.branchComparisonChart = new Chart(branchTrendsCtx, {
                        type: 'line',
                        data: { labels: rawDates, datasets: rebuiltDatasets },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'nearest', axis: 'x', intersect: false },
                            plugins: {
                                legend: { position: 'top', align: 'start', labels: { usePointStyle: true, padding: 20, font: { size: 12, weight: '500' }, boxWidth: 8, boxHeight: 8 } },
                                tooltip: {
                                    mode: 'index', intersect: false,
                                    backgroundColor: 'rgba(17, 24, 39, 0.95)', titleColor: '#fff', bodyColor: '#fff', borderColor: 'rgba(255,255,255,0.2)', borderWidth: 1,
                                    padding: 12, cornerRadius: 8, titleFont: { size: 13, weight: '600' }, bodyFont: { size: 12 },
                                    callbacks: {
                                        title: function(items) { return rawDates[items[0].dataIndex]; },
                                        label: function(context) {
                                            const value = context.parsed.y || 0;
                                            return context.dataset.label + ': ₱' + Number(value).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: { beginAtZero: true, grid: { color: 'rgba(241,245,249,0.6)', drawBorder: false, borderDash: [5,5] }, ticks: { callback: value => '₱' + Number(value).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 }), font: { size: 12, weight: '500' }, padding: 10, color: '#64748b' } },
                                x: { grid: { display: false }, ticks: { font: { size: 12, weight: '500' }, padding: 8, color: '#64748b', maxRotation: 45, minRotation: 45 } }
                            },
                            layout: { padding: { top: 20, right: 25, bottom: 10, left: 10 } },
                            animation: { duration: 1500, easing: 'easeInOutQuart' },
                            transitions: { active: { animation: { duration: 300 } } },
                            hover: { mode: 'nearest', intersect: false, animationDuration: 300 }
                        }
                    });
                } catch (err) {
                    console.error('Error creating branchComparisonChart on demand:', err);
                }
            };

            // Create the chart initially. If it was created while hidden and looks wrong, we'll recreate when shown.
            try { window.createBranchComparisonChart(); } catch(e) { console.error(e); }

            // Initially hide the branch chart
            branchTrendsCtx.style.display = 'none';
            branchTrendsCtx.style.opacity = 0;
            // Toggle function to switch between total revenue and branch comparison
            window.toggleBranchComparison = function() {
                try {
                    const revenueCanvas = document.getElementById('revenueTrendsChart');
                    const branchCanvas = document.getElementById('branchRevenueTrendsChart');
                    const toggleBtn = document.getElementById('toggleBranchComparison');
                    const branchPanel = document.getElementById('branchAnalysisPanel');

                    console.log('toggleBranchComparison called');

                    if (!revenueCanvas || !branchCanvas || !toggleBtn) {
                        console.warn('One or more required elements not found:', { revenueCanvas, branchCanvas, toggleBtn });
                        return;
                    }

                    // Ensure initial opacity values so transitions are visible
                    if (!revenueCanvas.style.opacity) revenueCanvas.style.opacity = 1;
                    if (!branchCanvas.style.opacity) branchCanvas.style.opacity = 0;

                    const showingBranch = branchCanvas.style.display !== 'none' && branchCanvas.style.display !== '';

                    // Prepare transitions
                    revenueCanvas.style.transition = 'opacity 220ms ease-in-out';
                    branchCanvas.style.transition = 'opacity 220ms ease-in-out';

                    if (!showingBranch) {
                        console.log('Switching to branch comparison');
                        // Fade out revenue, show branch comparison
                        revenueCanvas.style.opacity = 0;
                        // Make sure branch panel is visible (inline) to allow child canvas to measure
                        if (branchPanel) {
                            branchPanel.style.display = 'block';
                            branchPanel.style.opacity = 0;
                            branchPanel.style.transition = 'opacity 220ms ease-in-out';
                        }

                        setTimeout(() => {
                            revenueCanvas.style.display = 'none';
                            branchCanvas.style.display = 'block';
                            
                            // Function to check canvas size and create/update chart
                            function ensureChart(attempt = 0) {
                                try {
                                    const rect = branchCanvas.getBoundingClientRect();
                                    console.log('Branch canvas size:', rect.width, 'x', rect.height, 'attempt:', attempt);
                                    
                                    if (rect.width >= 100 && rect.height >= 100) {
                                        // Canvas has good size, create/update chart
                                        if (!window.branchComparisonChart || attempt === 0) {
                                            window.createBranchComparisonChart();
                                        } else {
                                            window.branchComparisonChart.resize();
                                            window.branchComparisonChart.update();
                                        }
                                        return; // Success
                                    }
                                    
                                    if (attempt < 3) { // Try up to 3 times
                                        setTimeout(() => ensureChart(attempt + 1), 150);
                                    }
                                } catch (e) {
                                    console.error('Error in ensureChart:', e);
                                }
                            }
                            
                            // Start checking after a short delay
                            setTimeout(() => ensureChart(0), 100);

                            // animate in
                            branchCanvas.style.opacity = 0;
                            requestAnimationFrame(() => { branchCanvas.style.opacity = 1; });
                            if (branchPanel) requestAnimationFrame(() => { branchPanel.style.opacity = 1; });

                            // update button label
                            const span = toggleBtn.querySelector('span');
                            if (span) span.textContent = 'Branch comparison';
                            toggleBtn.classList.add('active');
                        }, 240);
                    } else {
                        console.log('Switching to total revenue');
                        // Fade out branch, show revenue
                        branchCanvas.style.opacity = 0;
                        if (branchPanel) branchPanel.style.opacity = 0;

                        setTimeout(() => {
                            branchCanvas.style.display = 'none';
                            if (branchPanel) branchPanel.style.display = 'none';
                            revenueCanvas.style.display = 'block';

                            // Resize revenue chart and animate it in
                            setTimeout(() => {
                                if (window.revenueChart && typeof window.revenueChart.resize === 'function') {
                                    window.revenueChart.resize();
                                    window.revenueChart.update();
                                }
                            }, 30);

                            revenueCanvas.style.opacity = 0;
                            requestAnimationFrame(() => { revenueCanvas.style.opacity = 1; });
                            const span = toggleBtn.querySelector('span');
                            if (span) span.textContent = 'Total revenue';
                            toggleBtn.classList.remove('active');
                        }, 240);
                    }
                } catch (e) {
                    console.error('toggleBranchComparison error:', e);
                }
            };
        } catch (error) {
            console.error('Error creating branch comparison chart:', error);
        }
    }

    // Mini Charts Initialization
    // Mini Revenue Sparkline
    const miniRevenueCtx = document.getElementById('miniRevenueSparkline');
    if (miniRevenueCtx) {
        try {
            new Chart(miniRevenueCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($revenueTrends->pluck($granularity)->map(function($date) use ($granularity) {
                        return \Carbon\Carbon::parse($date)->format($granularity === 'monthly' ? 'M Y' : 'M j');
                    })) !!},
                    datasets: [{
                        data: {!! json_encode($revenueTrends->pluck('total_sales')) !!},
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    },
                    elements: {
                        point: { radius: 0 }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini revenue chart:', error);
        }
    }

    // Mini Branch Sparkline
    const miniBranchCtx = document.getElementById('miniBranchSparkline');
    if (miniBranchCtx) {
        try {
            new Chart(miniBranchCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($branchStats->pluck('branch.name')) !!},
                    datasets: [{
                        data: {!! json_encode($branchStats->pluck('total_revenue')) !!},
                        backgroundColor: 'rgba(102, 126, 234, 0.6)',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini branch chart:', error);
        }
    }

    // Mini Customer Retention Chart
    const miniRetentionCtx = document.getElementById('customerRetentionMiniChart');
    if (miniRetentionCtx) {
        try {
            const retentionData = {!! json_encode($customerRetention) !!};
            new Chart(miniRetentionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Repeat', 'New'],
                    datasets: [{
                        data: [
                            retentionData.repeat_customers || 0,
                            (retentionData.total_customers || 0) - (retentionData.repeat_customers || 0)
                        ],
                        backgroundColor: ['#667eea', '#e2e8f0'],
                        borderWidth: 0,
                        cutout: '70%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini retention chart:', error);
        }
    }

    // Mini Revenue Per Customer Chart
    const miniRpcCtx = document.getElementById('revenuePerCustomerMiniChart');
    if (miniRpcCtx) {
        try {
            new Chart(miniRpcCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($revenuePerCustomer->pluck('branch_name')) !!},
                    datasets: [{
                        data: {!! json_encode($revenuePerCustomer->pluck('revenue_per_customer')) !!},
                        backgroundColor: 'rgba(118, 75, 162, 0.6)',
                        borderColor: '#764ba2',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini revenue per customer chart:', error);
        }
    }

    // Mini Most Used Items Chart
    const miniItemsCtx = document.getElementById('mostUsedItemsMiniChart');
    if (miniItemsCtx) {
        try {
            new Chart(miniItemsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($mostUsedItems->pluck('label')) !!},
                    datasets: [{
                        data: {!! json_encode($mostUsedItems->pluck('total_quantity')) !!},
                        backgroundColor: 'rgba(79, 172, 254, 0.6)',
                        borderColor: '#4facfe',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini items chart:', error);
        }
    }

    // Mini Loyalty Points Chart
    const miniLoyaltyCtx = document.getElementById('loyaltyPointsMiniChart');
    if (miniLoyaltyCtx) {
        try {
            new Chart(miniLoyaltyCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($loyaltyPointsStats->pluck('label')) !!},
                    datasets: [{
                        data: {!! json_encode($loyaltyPointsStats->pluck('loyalty_points')) !!},
                        backgroundColor: 'rgba(67, 233, 123, 0.6)',
                        borderColor: '#43e97b',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        } catch (error) {
            console.error('Error creating mini loyalty chart:', error);
        }
    }
});

</script>
@endsection