@extends('layouts.app')

@section('title', 'Edit Transaction')

@section('content')
<style>
/* Professional Transaction Edit Styles */
.container-fluid {
    padding: 2rem;
    background: #f8f9fa;
    min-height: 100vh;
}

/* Header Styles */
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.page-subtitle {
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

/* Alert Styles */
.alert {
    border-radius: 10px;
    border: none;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    font-weight: 500;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
}

.alert ul {
    margin: 0.5rem 0 0 0;
    padding-left: 1.25rem;
}

.btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.btn-close:hover {
    opacity: 1;
}

/* Layout */
.edit-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
    align-items: start;
}

/* Form Cards */
.form-card {
    background: white;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.form-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
    border-bottom: none;
}

.card-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.optional-badge {
    background: rgba(255,255,255,0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-left: auto;
}

.card-body {
    padding: 2rem;
}

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.form-section {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.section-title {
    color: #495057;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

/* Form Controls */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    font-weight: 600;
    color: #495057;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}

.form-control {
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-control:readonly {
    background: #f8f9fa;
    color: #6c757d;
}

.total-input {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%) !important;
    color: #1976d2 !important;
    font-weight: 600;
    font-size: 1.1rem;
}

.form-help {
    color: #6c757d;
    font-size: 0.85rem;
    margin-top: 0.25rem;
}

.error-message {
    color: #dc3545;
    font-size: 0.85rem;
    font-weight: 500;
    margin-top: 0.25rem;
}

/* Radio Groups */
.radio-group {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.radio-item {
    display: flex;
    align-items: center;
}

.radio-item input[type="radio"] {
    display: none;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    font-weight: 500;
    color: #495057;
}

.radio-item input[type="radio"]:checked + .radio-label {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
}

.radio-label:hover {
    border-color: #667eea;
    transform: translateY(-2px);
}

/* Buttons */
.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    border: none;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    justify-content: center;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-outline-primary {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

/* Summary Panel */
.summary-container {
    position: sticky;
    top: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.summary-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.summary-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
}

.summary-title {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.summary-body {
    padding: 2rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f1f3f4;
}

.summary-item:last-of-type {
    border-bottom: none;
}

.summary-label {
    font-weight: 500;
    color: #6c757d;
}

.summary-value {
    font-weight: 600;
    color: #2c3e50;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 0;
    margin-top: 1rem;
    border-top: 2px solid #e9ecef;
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    margin: 1rem -2rem -2rem -2rem;
    padding: 1.5rem 2rem;
}

.total-label {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1976d2;
}

.total-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1976d2;
}

.summary-actions {
    padding: 0 2rem 2rem 2rem;
}

/* Help Card */
.help-card {
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
    border-radius: 15px;
    padding: 1.5rem;
    border-left: 4px solid #ffc107;
}

.help-content {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.help-content i {
    color: #856404;
    font-size: 1.2rem;
    margin-top: 0.25rem;
}

.help-content strong {
    color: #856404;
    font-weight: 600;
}

.help-content p {
    margin: 0.5rem 0 0 0;
    color: #856404;
    font-size: 0.9rem;
    line-height: 1.4;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .edit-layout {
        grid-template-columns: 1fr;
    }
    
    .summary-container {
        position: static;
    }
}

@media (max-width: 768px) {
    .container-fluid {
        padding: 1rem;
    }
    
    .header-content {
        flex-direction: column;
        align-items: stretch;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .radio-group {
        flex-direction: column;
    }
    
    .summary-total {
        margin: 1rem -1.5rem -1.5rem -1.5rem;
        padding: 1.5rem;
    }
}

/* Animation for form cards */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-card {
    animation: slideInUp 0.6s ease forwards;
}

.form-card:nth-child(1) { animation-delay: 0.1s; }
.form-card:nth-child(2) { animation-delay: 0.2s; }
.form-card:nth-child(3) { animation-delay: 0.3s; }

/* Focus states for accessibility */
.form-control:focus,
.radio-label:focus-within {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}

/* Loading state for buttons */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

/* Success state for form validation */
.form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94 1.5 1.5 3.5-3.5.94.94-4.44 4.44z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem 1rem;
}

.form-control.is-invalid {
    border-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 1.4 1.4 1.4-1.4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem 1rem;
}
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-title">
                <h1 class="page-title">
                    <i class="fas fa-edit"></i>
                    Edit Transaction
                </h1>
                <p class="page-subtitle">Update details for transaction #{{ $transaction->id }}</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Transactions
                </a>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="edit-layout">
        <div class="form-container">
            <form id="transactionForm" action="{{ route('transactions.update', $transaction->id) }}" method="POST" novalidate>
                @csrf
                @method('PATCH')

                <!-- Transaction Details Card -->
                <div class="form-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-receipt"></i>
                            Transaction Details
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="form-grid">
                            <!-- Customer Information -->
                            <div class="form-section">
                                <h4 class="section-title">
                                    <i class="fas fa-user"></i>
                                    Customer Information
                                </h4>
                                
                                <div class="form-group">
                                    <label for="phone_number" class="form-label">
                                        <i class="fas fa-phone"></i>
                                        Customer Phone Number *
                                    </label>
                                    <input type="text" id="phone_number" name="phone_number" class="form-control" value="{{ old('phone_number', $transaction->customer->phone ?? '') }}" required>
                                    @error('phone_number')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="customer_name" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Customer Name
                                    </label>
                                    <input type="text" id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name', $transaction->customer->name ?? '') }}">
                                    @error('customer_name')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="customer_gmail" class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Customer Email
                                    </label>
                                    <input type="email" id="customer_gmail" name="customer_gmail" class="form-control" value="{{ old('customer_gmail', $transaction->customer->gmail ?? '') }}">
                                    @error('customer_gmail')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="customer_address" class="form-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Customer Address
                                    </label>
                                    <textarea id="customer_address" name="customer_address" class="form-control" rows="3">{{ old('customer_address', $transaction->customer->address ?? '') }}</textarea>
                                    @error('customer_address')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="customer_description" class="form-label">
                                        <i class="fas fa-info-circle"></i>
                                        Customer Description
                                    </label>
                                    <textarea id="customer_description" name="customer_description" class="form-control" rows="3">{{ old('customer_description', $transaction->customer->description ?? '') }}</textarea>
                                    @error('customer_description')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="detergent_type" class="form-label">
                                        <i class="fas fa-tint"></i>
                                        Detergent Type
                                    </label>
                                    <select id="detergent_type" name="preferences[detergent_type]" class="form-control">
                                        <option value="">Select Detergent Type</option>
                                        <option value="hypoallergenic" {{ old('preferences.detergent_type', $transaction->customer->preferences['detergent_type'] ?? '') == 'hypoallergenic' ? 'selected' : '' }}>Hypoallergenic</option>
                                        <option value="regular" {{ old('preferences.detergent_type', $transaction->customer->preferences['detergent_type'] ?? '') == 'regular' ? 'selected' : '' }}>Regular</option>
                                        <option value="fragrance-free" {{ old('preferences.detergent_type', $transaction->customer->preferences['detergent_type'] ?? '') == 'fragrance-free' ? 'selected' : '' }}>Fragrance-Free</option>
                                    </select>
                                    @error('preferences.detergent_type')<div class="error-message">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <!-- Transaction Information -->
                            <div class="form-section">
                                <h4 class="section-title">
                                    <i class="fas fa-cogs"></i>
                                    Transaction Information
                                </h4>

                                <div class="form-group">
                                    <label for="service_type_id" class="form-label">
                                        <i class="fas fa-concierge-bell"></i>
                                        Service Type *
                                    </label>
                                    <select id="service_type_id" name="service_type_id" class="form-control" required>
                                        <option value="">Select Service</option>
                                        @foreach ($serviceTypes as $service)
                                            <option value="{{ $service->id }}" {{ old('service_type_id', $transaction->service_type_id) == $service->id ? 'selected' : '' }} data-price="{{ $service->price }}">{{ $service->name }} (₱{{ $service->price }})</option>
                                        @endforeach
                                    </select>
                                    @error('service_type_id')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="batches" class="form-label">
                                        <i class="fas fa-layer-group"></i>
                                        Number of Batches *
                                    </label>
                                    <input type="number" id="batches" name="batches" class="form-control" value="{{ old('batches', $transaction->batches) }}" min="1" required>
                                    @error('batches')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-truck"></i>
                                        Transaction Type *
                                    </label>
                                    <div class="radio-group">
                                        <div class="radio-item">
                                            <input type="radio" id="pickup" name="transaction_type" value="pickup" {{ old('transaction_type', $transaction->transaction_type) == 'pickup' ? 'checked' : '' }}>
                                            <label for="pickup" class="radio-label">
                                                <i class="fas fa-hand-paper"></i>
                                                Pickup
                                            </label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" id="delivery" name="transaction_type" value="delivery" {{ old('transaction_type', $transaction->transaction_type) == 'delivery' ? 'checked' : '' }}>
                                            <label for="delivery" class="radio-label">
                                                <i class="fas fa-truck"></i>
                                                Delivery
                                            </label>
                                        </div>
                                    </div>
                                    @error('transaction_type')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="date_time" id="dateTimeLabel" class="form-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        Date and Time *
                                    </label>
                                    <input type="datetime-local" id="date_time" name="date_time" class="form-control" value="{{ old('date_time', $transaction->pickup_date ?? $transaction->delivery_date) }}" required>
                                    <small id="dateTimeHelp" class="form-help">Please select a transaction type.</small>
                                    @error('date_time')<div class="error-message">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="amount" class="form-label">
                                        <i class="fas fa-dollar-sign"></i>
                                        Total Cost *
                                    </label>
                                    <input type="text" id="amount" name="amount" class="form-control total-input" value="{{ old('amount', $transaction->amount) }}" readonly required>
                                    @error('amount')<div class="error-message">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Services Card -->
                <div class="form-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle"></i>
                            Additional Laundry Services
                            <span class="optional-badge">Optional</span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div id="additionalServiceContainer"></div>
                        <button type="button" id="addServiceButton" class="btn btn-outline-primary">
                            <i class="fas fa-plus"></i>
                            Add Service
                        </button>
                    </div>
                </div>

                <!-- Additional Items Card -->
                <div class="form-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box"></i>
                            Additional Inventory Items
                            <span class="optional-badge">Optional</span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div id="additionalItemsContainer"></div>
                        <button type="button" id="addItemButton" class="btn btn-outline-primary">
                            <i class="fas fa-plus"></i>
                            Add Item
                        </button>
                    </div>
                </div>

                <input type="hidden" name="form_submitted" value="1">
            </form>
        </div>

        <!-- Summary Panel -->
        <div class="summary-container">
            <div class="summary-card">
                <div class="summary-header">
                    <h3 class="summary-title">
                        <i class="fas fa-calculator"></i>
                        Transaction Summary
                    </h3>
                </div>
                <div class="summary-body">
                    <div class="summary-item">
                        <span class="summary-label">Service</span>
                        <span class="summary-value" id="summaryService">-</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Batches</span>
                        <span class="summary-value" id="summaryBatches">-</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Date</span>
                        <span class="summary-value" id="summaryDate">-</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Type</span>
                        <span class="summary-value" id="summaryType">-</span>
                    </div>
                    <div class="summary-total">
                        <span class="total-label">Total</span>
                        <span class="total-value" id="summaryTotal">₱0.00</span>
                    </div>
                </div>
                <div class="summary-actions">
                    <button id="submitFromSummary" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i>
                        Update Transaction
                    </button>
                </div>
            </div>

            <div class="help-card">
                <div class="help-content">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                        <strong>Quick Tip:</strong>
                        <p>Use the summary panel to review details before saving. Prices update automatically as you make changes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



@section('scripts')
<script>
// Server-rendered inventory fallbacks so Add Item can use them if the AJAX fetch fails
window.__inventoryFallback = {!! json_encode(isset($transaction) && $transaction->branch_id ? \App\Models\InventoryItem::where('branch_id', $transaction->branch_id)->select('id','name','unit','quantity','price','branch_id')->get() : []) !!};
window.__inventoryFallbackAll = {!! json_encode(\App\Models\InventoryItem::select('id','name','unit','quantity','price','branch_id')->get()) !!};
// Existing additional items for this transaction (to prepopulate the edit form)
window.__transactionAdditionalItems = {!! json_encode($transaction->additionalInventoryItems->map(function($it){
    return [
        'inventory_id' => $it->id,
        'quantity' => isset($it->pivot) && isset($it->pivot->quantity) ? (float)$it->pivot->quantity : 1,
        'price' => isset($it->pivot) && isset($it->pivot->price) ? (float)$it->pivot->price : 0,
    ];
})) !!};

// Form validation and calculation logic
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('transactionForm');
    const serviceSelect = document.getElementById('service_type_id');
    const batchesInput = document.getElementById('batches');
    const amountInput = document.getElementById('amount');
    const transactionTypeRadios = document.querySelectorAll('input[name="transaction_type"]');
    const dateTimeInput = document.getElementById('date_time');
    const dateTimeLabel = document.getElementById('dateTimeLabel');
    const dateTimeHelp = document.getElementById('dateTimeHelp');
    
    // Summary elements
    const summaryService = document.getElementById('summaryService');
    const summaryBatches = document.getElementById('summaryBatches');
    const summaryDate = document.getElementById('summaryDate');
    const summaryType = document.getElementById('summaryType');
    const summaryTotal = document.getElementById('summaryTotal');
    
    // Calculate total cost (base only) — delegates to updateTotal which includes add-ons
    function calculateTotal() {
        updateTotal();
        updateSummary();
    }

    // Consolidated total calculation that includes base service, additional items and additional services
    function updateTotal() {
        let total = 0;
        // base service
        const selectedService = serviceSelect.selectedOptions[0];
        if (selectedService && selectedService.value) {
            const price = parseFloat(selectedService.dataset.price || 0);
            const batches = parseFloat(batchesInput.value || 0) || 0;
            total += price * batches;
        }

        // additional items
        document.querySelectorAll('#additionalItemsContainer .item-container').forEach(row => {
            const priceInp = row.querySelector('.item-price');
            const qtyInp = row.querySelector(`input[name^="additional_items"][name$="[quantity]"]`);
            if (priceInp && priceInp.value) {
                // price input is treated as line total (unit * qty)
                total += parseFloat(priceInp.value) || 0;
            } else if (qtyInp) {
                // if price not set, try to compute from selected option's data-price
                const sel = row.querySelector('.inventory-select');
                if (sel && sel.value) {
                    const unitPrice = parseFloat(sel.options[sel.selectedIndex].dataset.price || 0);
                    const qty = parseFloat(qtyInp.value || 0);
                    total += unitPrice * qty;
                }
            }
        });

        // additional services
        document.querySelectorAll('#additionalServiceContainer .item-container').forEach(row => {
            const priceInp = row.querySelector('input[name$="[price]"]');
            if (priceInp && priceInp.value) {
                total += parseFloat(priceInp.value) || 0;
            }
        });

        amountInput.value = total.toFixed(2);
        // update summary total element if exists
        const summaryTotalEl = document.getElementById('summaryTotal');
        if (summaryTotalEl) summaryTotalEl.textContent = `₱${total.toFixed(2)}`;
        return total;
    }
    
    // Update summary panel
    function updateSummary() {
        const serviceText = serviceSelect.selectedOptions[0]?.textContent || '-';
        const batches = batchesInput.value || '-';
        const date = dateTimeInput.value ? new Date(dateTimeInput.value).toLocaleString() : '-';
        const type = document.querySelector('input[name="transaction_type"]:checked')?.value || '-';
        const total = amountInput.value || '₱0.00';
        
        summaryService.textContent = serviceText;
        summaryBatches.textContent = batches;
        summaryDate.textContent = date;
        summaryType.textContent = type.charAt(0).toUpperCase() + type.slice(1);
        summaryTotal.textContent = `₱${total}`;
    }
    
    // Update date/time label based on transaction type
    function updateDateTimeLabel() {
        const selectedType = document.querySelector('input[name="transaction_type"]:checked')?.value;
        
        if (selectedType === 'pickup') {
            dateTimeLabel.innerHTML = '<i class="fas fa-calendar-alt"></i> Pickup Date and Time *';
            dateTimeHelp.textContent = 'Select when the laundry will be picked up.';
        } else if (selectedType === 'delivery') {
            dateTimeLabel.innerHTML = '<i class="fas fa-calendar-alt"></i> Delivery Date and Time *';
            dateTimeHelp.textContent = 'Select when the laundry will be delivered.';
        } else {
            dateTimeLabel.innerHTML = '<i class="fas fa-calendar-alt"></i> Date and Time *';
            dateTimeHelp.textContent = 'Please select a transaction type.';
        }
    }
    
    // Event listeners
    serviceSelect.addEventListener('change', calculateTotal);
    batchesInput.addEventListener('input', calculateTotal);
    transactionTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateDateTimeLabel);
    });
    dateTimeInput.addEventListener('change', updateSummary);
    
    // Submit from summary button - recalc totals before submit
    document.getElementById('submitFromSummary').addEventListener('click', function() {
        try { calculateTotal(); } catch (e) { console.debug('calculateTotal missing', e); }
        form.submit();
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        // Ensure amount is recalculated and synced before validation/submission
        try { calculateTotal(); } catch (err) { console.debug('calculateTotal error', err); }
        let isValid = true;
        
        // Clear previous validation states
        document.querySelectorAll('.form-control').forEach(input => {
            input.classList.remove('is-valid', 'is-invalid');
        });
        
        // Validate required fields
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.add('is-valid');
            }
        });
        
        // Validate phone number format
        const phoneInput = document.getElementById('phone_number');
        const phonePattern = /^[\+]?[0-9\s\-\(\)]{10,}$/;
        if (phoneInput.value && !phonePattern.test(phoneInput.value)) {
            phoneInput.classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate email format
        const emailInput = document.getElementById('customer_gmail');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailInput.value && !emailPattern.test(emailInput.value)) {
            emailInput.classList.add('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields correctly.');
        }
    });
    
    // Initialize
    calculateTotal();
    updateSummary();
    updateDateTimeLabel();
    
    // Add smooth scrolling for form sections
    document.querySelectorAll('.form-section').forEach(section => {
        const title = section.querySelector('.section-title');
        if (title) {
            title.style.cursor = 'pointer';
            title.addEventListener('click', function() {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    });
    
    // Add loading state to submit button
    form.addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitFromSummary');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    });
});

// Additional service and item management (copied from create view)
document.addEventListener('DOMContentLoaded', function() {
    // Helper to safely get element
    function $(id) { return document.getElementById(id); }

    // Add Item (inventory) functionality
    const addItemBtn = $('addItemButton');
    if (addItemBtn) {
        addItemBtn.addEventListener('click', async function() {
            const container = $('additionalItemsContainer');
            const itemCount = container.children.length;

            const itemDiv = document.createElement('div');
            itemDiv.className = 'item-container';
            itemDiv.innerHTML = `
                <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-box"></i> Item (choose from branch inventory)</label>
                        <select name="additional_items[${itemCount}][inventory_id]" class="form-control inventory-select" required>
                            <option value="">Loading items...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-hashtag"></i> Quantity</label>
                        <input type="number" name="additional_items[${itemCount}][quantity]" class="form-control" min="1" required>
                    </div>
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> Price</label>
                                <input type="number" name="additional_items[${itemCount}][price]" class="form-control item-price" step="0.01" min="0" required readonly>
                            </div>
                    <div class="form-group">
                        <label><i class="fas fa-eye"></i> Available</label>
                        <input type="text" class="form-control item-available" readonly value="-">
                    </div>
                </div>
            `;

            container.appendChild(itemDiv);

            // Fetch inventory via existing route (controller provides fallback arrays too)
            async function fetchInventory(branchId) {
                if (!branchId) return [];
                try {
                    const url = new URL('{{ route("services.inventory-items") }}', window.location.origin);
                    url.searchParams.set('branch_id', branchId);
                    const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) return [];
                    const data = await res.json();
                    return Array.isArray(data) ? data : [];
                } catch (e) { return []; }
            }

            function mapInventoryToOptions(items) {
                return items.map(i => {
                    const branchLabel = i.branch_names && i.branch_names.length ? ` — ${i.branch_names.join(', ')}` : '';
                    const unitLabel = i.unit ? ` ${i.unit}` : '';
                    const qty = i.quantity ?? 0;
                    const text = `${i.name}${branchLabel}`;
                    const price = i.price ?? '';
                    return `<option value="${i.id}" data-unit="${i.unit ?? ''}" data-qty="${qty}" data-price="${price}">${text}</option>`;
                }).join('');
            }

            const branchSelect = document.querySelector('select[name="branch_id"], select#branch_id');
            let branchId = branchSelect ? branchSelect.value : '';
            branchId = branchId || '{{ isset($transaction) && $transaction->branch_id ? $transaction->branch_id : '' }}' || 'all';

            const selectEl = itemDiv.querySelector('.inventory-select');
            const priceInput = itemDiv.querySelector('.item-price');

            let items = await fetchInventory(branchId);
            if (!items.length && branchId !== 'all') items = await fetchInventory('all');

            if (!items.length) {
                // try server fallbacks embedded on page
                items = window.__inventoryFallback || window.__inventoryFallbackAll || [];
            }

            if (!items || !items.length) {
                selectEl.innerHTML = '<option value="">No items available (check inventory)</option>';
            } else {
                selectEl.innerHTML = '<option value="">Select item</option>' + mapInventoryToOptions(items);
            }

            selectEl.addEventListener('change', function() {
                const selected = selectEl.options[selectEl.selectedIndex];
                const unit = selected ? selected.dataset.unit : '';
                const unitPrice = selected && selected.dataset.price ? parseFloat(selected.dataset.price) : 0;
                const availableQty = selected && selected.dataset.qty ? parseFloat(selected.dataset.qty) : '';

                const availableField = itemDiv.querySelector('.item-available');
                if (availableField) availableField.value = availableQty !== '' ? `${availableQty} ${unit}`.trim() : '-';

                const qtyInput = itemDiv.querySelector(`input[name="additional_items[${itemCount}][quantity]"]`);
                if (qtyInput) {
                    if (availableQty !== '') {
                        qtyInput.max = availableQty;
                        if (qtyInput.value && parseFloat(qtyInput.value) > parseFloat(availableQty)) qtyInput.value = availableQty;
                    } else {
                        qtyInput.removeAttribute('max');
                    }
                }

                const currentQty = qtyInput && qtyInput.value ? parseFloat(qtyInput.value) : 1;
                if (priceInput) priceInput.value = (unitPrice * currentQty).toFixed(2);
                if (typeof updateTotal === 'function') updateTotal();

                if (qtyInput) {
                    qtyInput.addEventListener('input', function() {
                        const q = this.value ? parseFloat(this.value) : 0;
                        const max = this.max ? parseFloat(this.max) : null;
                        if (max !== null && q > max) this.value = max;
                        if (priceInput) priceInput.value = (unitPrice * (this.value ? parseFloat(this.value) : 0)).toFixed(2);
                        if (typeof updateTotal === 'function') updateTotal();
                    });
                }
            });
        });
    }

    // Prepopulate additional items for edit page
    (function prepopulateAdditionalItems() {
        try {
            // Prefer old input (validation failure) over server-provided transaction items
            const existing = (function() {
                try {
                    const oldItems = {!! json_encode(old('additional_items', [])) !!} || [];
                    if (oldItems && oldItems.length) return oldItems;
                } catch (e) {}
                return window.__transactionAdditionalItems || [];
            })();
            if (!existing.length) return;
            const container = document.getElementById('additionalItemsContainer');
            existing.forEach((it, idx) => {
                // create item row (same structure as add handler)
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item-container';
                itemDiv.innerHTML = `
                    <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-box"></i> Item (choose from branch inventory)</label>
                            <select name="additional_items[${idx}][inventory_id]" class="form-control inventory-select" required>
                                <option value="">Loading items...</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-hashtag"></i> Quantity</label>
                            <input type="number" name="additional_items[${idx}][quantity]" class="form-control" min="1" required>
                        </div>
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> Price</label>
                                <input type="number" name="additional_items[${idx}][price]" class="form-control item-price" step="0.01" min="0" required readonly>
                            </div>
                        <div class="form-group">
                            <label><i class="fas fa-eye"></i> Available</label>
                            <input type="text" class="form-control item-available" readonly value="-">
                        </div>
                    </div>
                `;
                container.appendChild(itemDiv);

                const selectEl = itemDiv.querySelector('.inventory-select');
                const priceInput = itemDiv.querySelector('.item-price');
                const qtyInput = itemDiv.querySelector(`input[name="additional_items[${idx}][quantity]"]`);
                const availableField = itemDiv.querySelector('.item-available');

                // Populate options from embedded fallbacks
                let items = window.__inventoryFallback || window.__inventoryFallbackAll || [];
                if (!items || !items.length) items = [];
                if (items.length) {
                    selectEl.innerHTML = '<option value="">Select item</option>' + (items.map(i => {
                        const branchLabel = i.branch_names && i.branch_names.length ? ` — ${i.branch_names.join(', ')}` : '';
                        const unitLabel = i.unit ? ` ${i.unit}` : '';
                        const qty = i.quantity ?? 0;
                        const text = `${i.name}${branchLabel}`;
                        const price = i.price ?? '';
                        return `<option value="${i.id}" data-unit="${i.unit ?? ''}" data-qty="${qty}" data-price="${price}">${text}</option>`;
                    }).join(''));
                } else {
                    selectEl.innerHTML = '<option value="">No items available</option>';
                }

                // set selected value if present
                if (it.inventory_id) {
                    // Set qty first so price calculation uses correct value
                    if (qtyInput) qtyInput.value = it.quantity || 1;
                    selectEl.value = it.inventory_id;

                    // Try to immediately set available and price using option dataset
                    const sel = selectEl.options[selectEl.selectedIndex];
                    const availableQty = sel ? (sel.dataset.qty ? parseFloat(sel.dataset.qty) : '') : '';
                    const unit = sel ? sel.dataset.unit : '';
                    const unitPrice = sel && sel.dataset.price ? parseFloat(sel.dataset.price) : 0;
                    if (availableField) availableField.value = availableQty !== '' ? `${availableQty} ${unit}`.trim() : '-';
                    if (priceInput) priceInput.value = (unitPrice * (qtyInput && qtyInput.value ? parseFloat(qtyInput.value) : 1)).toFixed(2);

                    // Dispatch change to ensure any additional handlers run
                    selectEl.dispatchEvent(new Event('change'));
                }
                // wire up change handler similar to addItem
                selectEl.addEventListener('change', function() {
                    const selected = selectEl.options[selectEl.selectedIndex];
                    const unit = selected ? selected.dataset.unit : '';
                    const unitPrice = selected && selected.dataset.price ? parseFloat(selected.dataset.price) : 0;
                    const availableQty = selected && selected.dataset.qty ? parseFloat(selected.dataset.qty) : '';
                    if (availableField) availableField.value = availableQty !== '' ? `${availableQty} ${unit}`.trim() : '-';
                    if (qtyInput) {
                        if (availableQty !== '') {
                            qtyInput.max = availableQty;
                            if (qtyInput.value && parseFloat(qtyInput.value) > parseFloat(availableQty)) qtyInput.value = availableQty;
                        } else {
                            qtyInput.removeAttribute('max');
                        }
                    }
                    if (priceInput) priceInput.value = (unitPrice * (qtyInput && qtyInput.value ? parseFloat(qtyInput.value) : 1)).toFixed(2);
                    if (qtyInput) {
                        qtyInput.addEventListener('input', function() {
                            const q = this.value ? parseFloat(this.value) : 0;
                            const max = this.max ? parseFloat(this.max) : null;
                            if (max !== null && q > max) this.value = max;
                            if (priceInput) priceInput.value = (unitPrice * (this.value ? parseFloat(this.value) : 0)).toFixed(2);
                            if (typeof updateTotal === 'function') updateTotal();
                        });
                        // trigger initial price calculation on prepopulated qty
                        qtyInput.dispatchEvent(new Event('input'));
                    }
                });
            });
        } catch (e) {
            console.error('Failed to prepopulate additional items', e);
        }
    })();

    // Add Service functionality
    const addServiceBtn = $('addServiceButton');
    if (addServiceBtn) {
        addServiceBtn.addEventListener('click', function() {
            const container = $('additionalServiceContainer');
            const serviceCount = container.children.length;

            const serviceDiv = document.createElement('div');
            serviceDiv.className = 'item-container';
            serviceDiv.innerHTML = `
                <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-cog"></i> Service Name</label>
                        <select name="additional_services[${serviceCount}][service_type_id]" class="form-control service-select" required>
                            <option value="">Loading services...</option>
                        </select>
                    </div>
                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign"></i> Price</label>
                            <input type="number" name="additional_services[${serviceCount}][price]" class="form-control service-price" step="0.01" min="0" required readonly>
                        </div>
                    <div class="form-group">
                        <label><i class="fas fa-sticky-note"></i> Note</label>
                        <input type="text" name="additional_services[${serviceCount}][note]" class="form-control" placeholder="Optional note">
                    </div>
                </div>
            `;

            container.appendChild(serviceDiv);

            const sel = serviceDiv.querySelector('.service-select');
            const priceInput = serviceDiv.querySelector('.service-price');
            if (sel) {
                const source = document.getElementById('service_type_id');
                let opts = '<option value="">Select service</option>';
                Array.from(source.options).forEach(o => {
                    if (!o.value) return;
                    const txt = o.textContent || o.innerText || o.text || '';
                    const p = o.dataset.price || '';
                    opts += `<option value="${o.value}" data-price="${p}">${txt}</option>`;
                });
                sel.innerHTML = opts;

                sel.addEventListener('change', function() {
                    const opt = sel.options[sel.selectedIndex];
                    const uprice = opt && opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
                    if (priceInput) priceInput.value = uprice ? uprice.toFixed(2) : '';
                    if (typeof updateTotal === 'function') updateTotal();
                });

                if (priceInput) priceInput.addEventListener('input', function() { if (typeof updateTotal === 'function') updateTotal(); });
            }
        });
    }
});
</script>
@endsection