@extends('layouts.app')

@section('title', 'Daily Submissions')

@section('content')
<style>
    .submissions-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .submissions-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .submissions-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .submissions-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .submission-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .new-submission {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .new-submission a {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .new-submission a:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
        color: white;
        text-decoration: none;
    }

    .alert-message {
        margin: 16px 32px;
        padding: 16px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-message.success {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        border: 1px solid #86efac;
    }

    .alert-message.error {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .filter-form > div {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-form label {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }

    .filter-form input,
    .filter-form select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .filter-form button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .filter-form button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    }

    .filter-form a {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #64748b;
        border: 2px solid #e2e8f0;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .filter-form a:hover {
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
        color: #374151;
        text-decoration: none;
    }

    #selectionToolbarRow {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 32px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    #selectionToolbarRow .selection-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    #selectionToolbarRow .selection-actions {
        display: flex;
        gap: 12px;
    }

    #selectionToolbarRow button {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    #selectionToolbarRow button:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-1px);
    }

    #submissions-table-wrapper {
        overflow-x: auto;
        padding: 0;
    }

    #submissionsTable {
        width: 100%;
        border-collapse: collapse;
        background: white;
        font-size: 0.9rem;
    }

    #submissionsTable thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    #submissionsTable th {
        padding: 20px 16px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    #submissionsTable td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
    }

    #submissionsTable tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .staff-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .staff-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .staff-details h6 {
        margin: 0;
        font-weight: 600;
        color: #1a202c;
    }

    .staff-details small {
        color: #64748b;
        font-size: 0.8rem;
    }

    .revenue-amount {
        font-weight: 700;
        color: #059669;
        font-size: 1.1rem;
    }

    .view-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .view-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .pagination {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
    }

    .no-submissions {
        text-align: center;
        padding: 60px 32px;
        color: #64748b;
        font-size: 1.1rem;
        font-weight: 500;
    }

    /* Modal Styling */
    #selectionBreakdownModal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    #selectionBreakdownModal .modal-content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        max-width: 800px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
    }

    #selectionBreakdownModal .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 24px 32px;
        border-radius: 20px 20px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #selectionBreakdownModal .modal-header h5 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }

    #selectionBreakdownModal .modal-header button {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    #selectionBreakdownModal .modal-header button:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    #selectionBreakdownModal .modal-body {
        padding: 32px;
    }

    #selectionBreakdownModal table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    #selectionBreakdownModal th,
    #selectionBreakdownModal td {
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    #selectionBreakdownModal th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        font-weight: 700;
        color: #374151;
    }

    #selectionBreakdownModal tfoot th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
    }

    #selectionBreakdownModal .modal-footer {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 0 0 20px 20px;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    #selectionBreakdownModal .modal-footer button {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
    }

    #selectionBreakdownModal .modal-footer .btn-secondary {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    #selectionBreakdownModal .modal-footer .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    #selectionBreakdownModal .modal-footer button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    @media (max-width: 768px) {
        .submissions-container {
            padding: 16px;
        }

        .submissions-header {
            padding: 24px;
        }

        .submissions-header h1 {
            font-size: 2rem;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        #submissionsTable {
            font-size: 0.8rem;
        }

        #submissionsTable th,
        #submissionsTable td {
            padding: 12px 8px;
        }

        .staff-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }
</style>

<div class="submissions-container">
    <!-- Submissions Header -->
    <div class="submissions-header">
        <h1>Daily Submissions</h1>
        <p>Review and manage staff daily submissions per branch</p>
            </div>

    <div class="submission-wrapper">
            @if(!in_array(Auth::user()->role, ['admin', 'admin_assistant']))
                @if(Route::has('daily-submissions.create'))
                <div class="new-submission">
                    <a href="{{ route('daily-submissions.create') }}">
                        <i class="bi bi-plus-circle-fill"></i> New Submission
                    </a>
                    </div>
                @endif
            @endif

        {{-- Display server messages --}}
        @foreach (['success', 'error'] as $msg)
            @if (session($msg))
                <div class="alert-message {{ $msg }}">
                    <i class="bi bi-{{ $msg === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' }}"></i>
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        {{-- Filters Form --}}
        <form method="GET" action="{{ route('daily-submissions.index') }}" class="filter-form">
            <div>
                <label><i class="bi bi-calendar-event"></i> From Date:</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div>
                <label><i class="bi bi-calendar-check"></i> To Date:</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}">
            </div>
            @if(!empty($branches))
                <div>
                    <label><i class="bi bi-building"></i> Branch:</label>
                    <select name="branch_id">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <label><i class="bi bi-search"></i> Search:</label>
                <input type="text" name="search" placeholder="Search by staff, ID, or branch" value="{{ request('search') ?? '' }}">
            </div>
            <div>
                <button type="submit"><i class="bi bi-funnel"></i> Apply Filters</button>
                <a href="{{ route('daily-submissions.index') }}"><i class="bi bi-arrow-clockwise"></i> Clear</a>
            </div>
        </form>

        {{-- Table --}}
        @if ($submissions->isNotEmpty())
            <div id="selectionToolbarRow" style="display:none;">
                <div class="selection-info">
                <div>
                        <i class="bi bi-check-square"></i> <span id="selectedCount">0</span> selected
                    </div>
                    <div>Total Revenue: <strong id="selectionTotalRevenue">₱0.00</strong> • Transactions: <strong id="selectionTotalTransactions">0</strong></div>
                </div>
                <div class="selection-actions">
                    <button id="addSelectedBtn">
                        <i class="bi bi-calculator"></i> Compute
                        <span id="addSelectedSpinner" style="display:none;"><i class="bi bi-hourglass-split"></i></span>
                    </button>
                    <button id="clearSelectionBtn">
                        <i class="bi bi-x-circle"></i> Clear
                    </button>
                </div>
            </div>

            <div id="submissions-table-wrapper">
                <table id="submissionsTable">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th><i class="bi bi-hash"></i> #</th>
                            <th><i class="bi bi-person"></i> Staff</th>
                            <th><i class="bi bi-building"></i> Branch</th>
                            <th><i class="bi bi-currency-dollar"></i> Total Revenue</th>
                            <th><i class="bi bi-calendar"></i> Submitted At</th>
                            <th><i class="bi bi-gear-fill"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr data-id="{{ $submission->id }}" data-transactions="{{ $submission->transactions ?? 0 }}">
                                <td><input type="checkbox" class="select-submission" value="{{ $submission->id }}"></td>
                                <td>{{ $submission->id }}</td>
                                <td>
                                    <div class="staff-info">
                                        <div class="staff-avatar">
                                            {{ strtoupper(substr($submission->staff->name ?? 'U',0,1)) }}
                                        </div>
                                        <div class="staff-details">
                                            <h6>{{ $submission->staff->name ?? 'Unknown' }}</h6>
                                            <small>{{ $submission->staff->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $submission->branch->name ?? 'Unknown' }}</td>
                                <td>
                                    <span class="revenue-amount">₱{{ number_format($submission->total_revenue ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    @if ($submission->submitted_at instanceof \Carbon\Carbon)
                                        {{ $submission->submitted_at->format('M d, Y H:i') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($submission->submitted_at)->format('M d, Y H:i') }}
                                    @endif
                                </td>
                                <td>
                                    @if(Route::has('daily-submissions.show'))
                                        <a href="{{ route('daily-submissions.show', $submission) }}" class="view-btn">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    @else
                                        <span class="view-btn" style="opacity: 0.6; cursor: not-allowed;">
                                            <i class="bi bi-eye"></i> View
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $submissions->appends(request()->except('page'))->links('vendor.pagination.custom') }}
            </div>
        @else
            <div class="no-submissions">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 16px;"></i>
                <h3>No Daily Submissions Found</h3>
                <p>No submissions match your current filters. Try adjusting your search criteria.</p>
            </div>
        @endif
    </div>
</div>

<!-- Selection Breakdown Modal -->
<div id="selectionBreakdownModal">
    <div class="modal-content">
        <div class="modal-header">
                <h5>Selected Submissions Breakdown</h5>
            <button type="button" id="closeModalBtn">
                <i class="bi bi-x"></i>
            </button>
            </div>
        <div class="modal-body">
                <table>
                    <thead>
                        <tr>
                        <th><i class="bi bi-building"></i> Branch</th>
                        <th><i class="bi bi-calendar"></i> Date</th>
                        <th><i class="bi bi-currency-dollar"></i> Revenue</th>
                        <th><i class="bi bi-list-ul"></i> Transactions</th>
                        </tr>
                    </thead>
                    <tbody id="selectionBreakdownTbody">
                        <!-- populated dynamically -->
                    </tbody>
                    <tfoot>
                        <tr>
                        <th colspan="2"><i class="bi bi-calculator"></i> Total</th>
                            <th id="modalTotalRevenue">₱0.00</th>
                            <th id="modalTotalTransactions">0</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <div class="modal-footer">
            <button type="button" id="modalCloseBtn" class="btn-secondary">
                <i class="bi bi-x-circle"></i> Close
            </button>
            <button type="button" id="modalConfirmBtn" class="btn-primary">
                <i class="bi bi-check-circle"></i> Confirm
            </button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Selection functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const selectSubmissionCheckboxes = document.querySelectorAll('.select-submission');
    const selectionToolbarRow = document.getElementById('selectionToolbarRow');
    const selectedCountSpan = document.getElementById('selectedCount');
    const selectionTotalRevenueSpan = document.getElementById('selectionTotalRevenue');
    const selectionTotalTransactionsSpan = document.getElementById('selectionTotalTransactions');
    const addSelectedBtn = document.getElementById('addSelectedBtn');
    const clearSelectionBtn = document.getElementById('clearSelectionBtn');
    const selectionBreakdownModal = document.getElementById('selectionBreakdownModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const modalConfirmBtn = document.getElementById('modalConfirmBtn');

    // Track selected submissions
    let selectedSubmissions = new Set();
    let submissionData = {};

    // Initialize submission data
    document.querySelectorAll('tr[data-id]').forEach(row => {
        const id = row.getAttribute('data-id');
        const revenue = parseFloat(row.querySelector('.revenue-amount')?.textContent.replace('₱', '').replace(/,/g, '') || '0');
        const branch = row.cells[3].textContent.trim();
        const date = row.cells[5].textContent.trim();
        const transactionsCount = parseInt(row.getAttribute('data-transactions') || '0', 10);
        
        submissionData[id] = {
            revenue: revenue,
            branch: branch,
            date: date,
            transactions: transactionsCount
        };
    });

    // Select all functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            selectSubmissionCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
                if (isChecked) {
                    selectedSubmissions.add(checkbox.value);
                } else {
                    selectedSubmissions.delete(checkbox.value);
                }
            });
            updateSelectionUI();
        });
    }

    // Individual checkbox functionality
    selectSubmissionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                selectedSubmissions.add(this.value);
            } else {
                selectedSubmissions.delete(this.value);
            }
            updateSelectAllState();
            updateSelectionUI();
        });
    });

    // Update select all checkbox state
    function updateSelectAllState() {
        if (selectAllCheckbox) {
            const totalCheckboxes = selectSubmissionCheckboxes.length;
            const checkedCheckboxes = Array.from(selectSubmissionCheckboxes).filter(cb => cb.checked).length;
            
            selectAllCheckbox.checked = checkedCheckboxes === totalCheckboxes;
            selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
        }
    }

    // Update selection UI
    function updateSelectionUI() {
        const count = selectedSubmissions.size;
        
        if (count > 0) {
            selectionToolbarRow.style.display = 'flex';
            
            // Calculate totals
            let totalRevenue = 0;
            let totalTransactions = 0;
            
            selectedSubmissions.forEach(id => {
                if (submissionData[id]) {
                    totalRevenue += submissionData[id].revenue;
                    totalTransactions += submissionData[id].transactions;
                }
            });
            
            selectedCountSpan.textContent = count;
            selectionTotalRevenueSpan.textContent = `₱${totalRevenue.toFixed(2)}`;
            selectionTotalTransactionsSpan.textContent = totalTransactions;
        } else {
            selectionToolbarRow.style.display = 'none';
        }
    }

    // Clear selection
    if (clearSelectionBtn) {
        clearSelectionBtn.addEventListener('click', function() {
            selectedSubmissions.clear();
            selectSubmissionCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
            updateSelectionUI();
        });
    }

    // Show breakdown modal
    if (addSelectedBtn) {
        addSelectedBtn.addEventListener('click', function() {
            if (selectedSubmissions.size === 0) {
                alert('Please select at least one submission.');
                return;
            }
            
            showBreakdownModal();
        });
    }

    // Show breakdown modal
    function showBreakdownModal() {
        const tbody = document.getElementById('selectionBreakdownTbody');
        tbody.innerHTML = '';
        
        let totalRevenue = 0;
        let totalTransactions = 0;
        
        selectedSubmissions.forEach(id => {
            if (submissionData[id]) {
                const data = submissionData[id];
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${data.branch}</td>
                    <td>${data.date}</td>
                    <td>₱${data.revenue.toFixed(2)}</td>
                    <td>${data.transactions}</td>
                `;
                tbody.appendChild(row);
                
                totalRevenue += data.revenue;
                totalTransactions += data.transactions;
            }
        });
        
        document.getElementById('modalTotalRevenue').textContent = `₱${totalRevenue.toFixed(2)}`;
        document.getElementById('modalTotalTransactions').textContent = totalTransactions;
        
        selectionBreakdownModal.style.display = 'flex';
    }

    // Close modal functions
    function closeModal() {
        selectionBreakdownModal.style.display = 'none';
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }

    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', closeModal);
    }

    // Close modal when clicking outside
    selectionBreakdownModal.addEventListener('click', function(e) {
        if (e.target === selectionBreakdownModal) {
            closeModal();
        }
    });

    // Confirm action
    if (modalConfirmBtn) {
        modalConfirmBtn.addEventListener('click', function() {
            // Here you would typically send the selected submissions to the server
            // For now, we'll just show an alert
            alert(`Processing ${selectedSubmissions.size} selected submissions...`);
            closeModal();
        });
    }

    // Form submission enhancements
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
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
});
</script>
@endsection
