@extends('layouts.app')

@section('title', 'Create Daily Submission')
@section('content')
<style>
    .submission-container {
        max-width: 100%;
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

    .submission-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .revenue-summary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 32px;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .revenue-summary .revenue-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .revenue-summary .revenue-amount {
        font-size: 2rem;
        font-weight: 700;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .revenue-summary .revenue-details {
        text-align: right;
        opacity: 0.9;
    }

    .submission-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .form-section {
        padding: 32px;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .form-section h3 {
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

    .form-section h3::before {
        content: '';
        width: 4px;
        height: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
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
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .form-group input[readonly] {
        background: #f8fafc;
        color: #64748b;
        cursor: not-allowed;
    }

    .error-message {
        color: #dc2626;
        font-size: 0.8rem;
        font-weight: 500;
        margin-top: 4px;
    }

    .alert-message {
        padding: 16px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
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

    .machine-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .machine-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .machine-table th {
        padding: 16px;
        text-align: center;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .machine-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
    }

    .machine-table input {
        width: 100%;
        max-width: 120px;
        margin: 0 auto;
        text-align: center;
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
    }

    .inventory-table tfoot th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
    }

    .expense-entries {
        margin-bottom: 24px;
    }

    .expense-entry {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 12px;
        padding: 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .expense-entry input {
        flex: 1;
    }

    .expense-entry button {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .expense-entry button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .add-expense-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        margin-bottom: 16px;
    }

    .add-expense-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    }

    .expense-total {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        text-align: center;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .submit-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 32px;
        text-align: center;
    }

    .submit-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .submit-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:disabled {
        background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .already-submitted-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .already-submitted-modal {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        max-width: 500px;
        width: 90%;
        overflow: hidden;
    }

    .already-submitted-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 24px 32px;
        text-align: center;
    }

    .already-submitted-header .icon {
        font-size: 3rem;
        margin-bottom: 16px;
    }

    .already-submitted-body {
        padding: 32px;
        text-align: center;
    }

    .already-submitted-body h3 {
        color: #1a202c;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .already-submitted-body p {
        color: #64748b;
        margin-bottom: 24px;
    }

    .already-submitted-footer {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        text-align: center;
    }

    .close-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .no-inventory {
        text-align: center;
        padding: 40px;
        color: #64748b;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border: 2px dashed #e2e8f0;
    }

    .no-inventory i {
        font-size: 3rem;
        color: #cbd5e0;
        margin-bottom: 16px;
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

        .form-grid {
            grid-template-columns: 1fr;
        }

        .expense-entry {
            flex-direction: column;
            align-items: stretch;
        }

        .revenue-summary .revenue-info {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="submission-container">
    <!-- Submission Header -->
    <div class="submission-header">
        <h1>Create Daily Submission</h1>
        <p>Record cash, expenses, and machine readings for the day</p>
        </div>

        {{-- Branch revenue summary for today --}}
    <div class="revenue-summary">
        <div class="revenue-info">
        <div>
                <div style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px;">
                    <i class="bi bi-currency-dollar"></i> Total Revenue for Today
                </div>
                <div class="revenue-amount">₱{{ number_format($totalRevenue ?? 0, 2) }}</div>
            </div>
            <div class="revenue-details">
                <div><i class="bi bi-building"></i> Branch: {{ $branchName ?? (auth()->user()->branch_id ?? 'N/A') }}</div>
                <div><i class="bi bi-calendar"></i> {{ \Carbon\Carbon::now()->format('M d, Y') }}</div>
                </div>
            </div>
        </div>

    <div class="submission-wrapper">
            @if(!empty($alreadySubmitted))
            <div id="alreadySubmittedOverlay" class="already-submitted-overlay">
                <div class="already-submitted-modal">
                    <div class="already-submitted-header">
                        <div class="icon">✓</div>
                        <h3>Already Submitted</h3>
                                </div>
                    <div class="already-submitted-body">
                        <p>You have already submitted today's report for this branch.</p>
                                    @if(!empty($todaySubmission))
                            <div style="background: rgba(255, 255, 255, 0.1); padding: 16px; border-radius: 8px; margin-top: 16px;">
                                <strong>Submitted by:</strong> {{ $todaySubmission->staff->name ?? 'Staff' }}<br>
                                <strong>Date:</strong> {{ \Carbon\Carbon::parse($todaySubmission->submitted_at)->format('M d, Y H:i') }}
                            </div>
                                    @endif
                                </div>
                    <div class="already-submitted-footer">
                        <button id="closeAlreadySubmitted" type="button" class="close-btn">
                            <i class="bi bi-x-circle"></i> Close
                        </button>
                        </div>
                    </div>
                </div>
            @endif

            @foreach (['success','error'] as $msg)
                @if(session($msg))
                <div class="alert-message {{ $msg }}">
                    <i class="bi bi-{{ $msg === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' }}"></i>
                    {{ session($msg) }}
                </div>
                @endif
            @endforeach

            @if ($errors->any())
            <div class="alert-message error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Whoops!</strong> Please check the following:
                    <ul style="margin-top: 8px; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                </div>
            @endif

            @php
                $authName = auth()->user()->name ?? '';
                $performedNameParts = preg_split('/\s+/', trim($authName));
            @endphp

            <form action="{{ route('daily-submissions.store') }}" method="POST" id="submissionForm" @if(!empty($alreadySubmitted)) data-disabled="1" @endif>
                @csrf

            <div class="form-section">
                <h3><i class="bi bi-info-circle"></i> General Information</h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="bi bi-receipt"></i> Receipt Start *</label>
                            <input type="text" name="receipt_start" value="{{ old('receipt_start') }}" required>
                        @error('receipt_start')<div class="error-message">{{ $message }}</div>@enderror
                        </div>

                    <div class="form-group">
                        <label><i class="bi bi-receipt-cutoff"></i> Receipt End *</label>
                            <input type="text" name="receipt_end" value="{{ old('receipt_end') }}" required>
                        @error('receipt_end')<div class="error-message">{{ $message }}</div>@enderror
                        </div>

                    <div class="form-group">
                        <label><i class="bi bi-cash-coin"></i> Cash Drawer Start *</label>
                            <input type="number" step="0.01" min="0" name="cash_drawer_start" value="{{ old('cash_drawer_start') }}" required>
                        @error('cash_drawer_start')<div class="error-message">{{ $message }}</div>@enderror
                        </div>

                    <div class="form-group">
                        <label><i class="bi bi-cash-stack"></i> Cash Drawer End *</label>
                            <input type="number" step="0.01" min="0" name="cash_drawer_end" value="{{ old('cash_drawer_end') }}" required>
                        @error('cash_drawer_end')<div class="error-message">{{ $message }}</div>@enderror
                        </div>

                    <div class="form-group">
                        <label><i class="bi bi-person-badge"></i> Staff On-Duty *</label>
                            <input type="text" name="staff_on_duty" value="{{ old('staff_on_duty', auth()->user()->name ?? '') }}" required>
                        @error('staff_on_duty')<div class="error-message">{{ $message }}</div>@enderror
                        </div>

                    <div class="form-group">
                        <label><i class="bi bi-person-check"></i> Performed By - First Name *</label>
                            <input type="text" name="performed_by_first_name" value="{{ old('performed_by_first_name', $performedNameParts[0] ?? '') }}" required readonly>
                        @error('performed_by_first_name')<div class="error-message">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label><i class="bi bi-person-check"></i> Performed By - Last Name *</label>
                            <input type="text" name="performed_by_last_name" value="{{ old('performed_by_last_name', count($performedNameParts) > 1 ? $performedNameParts[count($performedNameParts) - 1] : '') }}" required readonly>
                        @error('performed_by_last_name')<div class="error-message">{{ $message }}</div>@enderror
                    </div>
                        </div>
                    </div>

            <div class="form-section">
                <h3><i class="bi bi-gear"></i> Machine Counter Readings</h3>
                <table class="machine-table">
                            <thead>
                                <tr>
                            <th><i class="bi bi-hash"></i> #</th>
                            <th><i class="bi bi-droplet"></i> Washer</th>
                            <th><i class="bi bi-thermometer-sun"></i> Dryer</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 1; $i <= 5; $i++)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>
                                            <input type="number" name="machine_readings[{{ $i - 1 }}][washer]" value="{{ old("machine_readings." . ($i - 1) . ".washer") }}" required>
                                        </td>
                                        <td>
                                            <input type="number" name="machine_readings[{{ $i - 1 }}][dryer]" value="{{ old("machine_readings." . ($i - 1) . ".dryer") }}" required>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

            <div class="form-section">
                <h3><i class="bi bi-chat-text"></i> Comment</h3>
                <div class="form-group">
                    <label><i class="bi bi-pencil"></i> Daily Activities Description *</label>
                        <textarea name="comment" rows="4" required placeholder="Describe today's activities...">{{ old('comment') }}</textarea>
                    </div>
                </div>

            <div class="form-section">
                <h3><i class="bi bi-calculator"></i> Expenses & Discounts</h3>
                <div id="expense-entries" class="expense-entries">
                            @if(old('expenses'))
                                @foreach(old('expenses') as $idx => $exp)
                            <div class="expense-entry">
                                        <input type="text" name="expenses[{{ $idx }}][details]" placeholder="Expense details" value="{{ $exp['details'] ?? '' }}" required>
                                        <input type="number" name="expenses[{{ $idx }}][amount]" step="0.01" min="0" placeholder="Amount" value="{{ $exp['amount'] ?? '' }}" required>
                                <button type="button" class="remove-expense">
                                    <i class="bi bi-trash"></i> Remove
                                </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div>
                    <button type="button" id="add-expense" class="add-expense-btn">
                        <i class="bi bi-plus-circle"></i> Add Expense
                    </button>
                    <div class="expense-total">
                        <i class="bi bi-calculator"></i> Total Expenses: <span id="expenseTotal">₱0.00</span>
                    </div>
                        </div>
                    </div>

            <div class="form-section">
                <h3><i class="bi bi-box-seam"></i> Inventory Sales (used today)</h3>
                        @if(isset($inventorySales) && $inventorySales->count())
                    <table class="inventory-table">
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
                                            <td>₱{{ number_format($item->price, 2) }}</td>
                                            <td>{{ number_format($item->quantity_used ?? 0, 2) }}</td>
                                            <td>₱{{ number_format($item->subtotal, 2) }}</td>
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
                    <div class="no-inventory">
                        <i class="bi bi-inbox"></i>
                        <h4>No Inventory Used Today</h4>
                        <p>No inventory items were used for today's operations.</p>
                    </div>
                        @endif
                    </div>

            <div class="submit-section">
                <button type="submit" id="submitBtn" class="submit-btn" @if(!empty($alreadySubmitted)) disabled @endif>
                    <i class="bi bi-check-circle"></i> Submit Daily Submission
                </button>
                </div>
            </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Close already submitted modal
    const closeAlreadySubmitted = document.getElementById('closeAlreadySubmitted');
    const alreadySubmittedOverlay = document.getElementById('alreadySubmittedOverlay');
    
    if (closeAlreadySubmitted && alreadySubmittedOverlay) {
        closeAlreadySubmitted.addEventListener('click', function() {
            alreadySubmittedOverlay.style.display = 'none';
        });
    }

    // Expense management
    const addExpenseBtn = document.getElementById('add-expense');
    const expenseEntries = document.getElementById('expense-entries');
    const expenseTotal = document.getElementById('expenseTotal');
    let expenseIndex = 0;

    // Initialize expense index
    const existingExpenses = document.querySelectorAll('.expense-entry');
    expenseIndex = existingExpenses.length;

    // Add expense entry
    if (addExpenseBtn) {
        addExpenseBtn.addEventListener('click', function() {
            const expenseEntry = document.createElement('div');
            expenseEntry.className = 'expense-entry';
            expenseEntry.innerHTML = `
                <input type="text" name="expenses[${expenseIndex}][details]" placeholder="Expense details" required>
                <input type="number" name="expenses[${expenseIndex}][amount]" step="0.01" min="0" placeholder="Amount" required>
                <button type="button" class="remove-expense">
                    <i class="bi bi-trash"></i> Remove
                </button>
            `;
            
            expenseEntries.appendChild(expenseEntry);
            expenseIndex++;
            
            // Add remove functionality
            const removeBtn = expenseEntry.querySelector('.remove-expense');
            removeBtn.addEventListener('click', function() {
                expenseEntry.remove();
                updateExpenseTotal();
            });
            
            // Add amount change listener
            const amountInput = expenseEntry.querySelector('input[name*="[amount]"]');
            amountInput.addEventListener('input', updateExpenseTotal);
        });
    }

    // Remove expense functionality for existing entries
    document.querySelectorAll('.remove-expense').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.expense-entry').remove();
            updateExpenseTotal();
        });
    });

    // Update expense total
    function updateExpenseTotal() {
        const amountInputs = document.querySelectorAll('input[name*="[amount]"]');
        let total = 0;
        
        amountInputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });
        
        if (expenseTotal) {
            expenseTotal.textContent = `₱${total.toFixed(2)}`;
        }
    }

    // Add amount change listeners to existing inputs
    document.querySelectorAll('input[name*="[amount]"]').forEach(input => {
        input.addEventListener('input', updateExpenseTotal);
    });

    // Form submission enhancements
    const form = document.getElementById('submissionForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            if (submitBtn.disabled) {
                e.preventDefault();
                return false;
            }
            
            // Add loading state
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
            submitBtn.disabled = true;
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 10000);
        });
    }

    // Machine readings validation
    const machineInputs = document.querySelectorAll('.machine-table input');
    machineInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    // Cash drawer validation
    const cashInputs = document.querySelectorAll('input[name*="cash_drawer"]');
    cashInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    // Real-time form validation
    const requiredInputs = document.querySelectorAll('input[required], textarea[required]');
    requiredInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.style.borderColor = '#dc2626';
            } else {
                this.style.borderColor = '#e2e8f0';
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.style.borderColor = '#10b981';
            }
        });
    });

    // Initialize expense total
    updateExpenseTotal();
});
</script>
@endsection
