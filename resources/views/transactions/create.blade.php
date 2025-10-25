@extends('layouts.app')

@section('title', 'Create Transaction')

@section('content')
<style>
    .transaction-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .transaction-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .transaction-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .transaction-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .transaction-wrapper {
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

    /* Layout helper to place the transaction summary to the right of customer info */
    .customer-row {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 24px;
        align-items: start;
        margin-bottom: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        color: #374151;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-control {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        font-weight: 500;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .alert-message {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #10b981;
    }

    .alert-error {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        border: 1px solid #ef4444;
    }

    .alert-warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border: 1px solid #f59e0b;
    }

    .summary-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 24px;
        border-radius: 16px;
        border: 2px solid #e2e8f0;
        margin-bottom: 24px;
    }

    .summary-card h4 {
        color: #374151;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .summary-item:last-child {
        border-bottom: none;
        font-weight: 700;
        font-size: 1.1rem;
        color: #1a202c;
    }

    .summary-label {
        color: #64748b;
        font-weight: 500;
    }

    .summary-value {
        color: #1a202c;
        font-weight: 600;
    }

    .radio-group {
        display: flex;
        gap: 24px;
        margin-bottom: 16px;
    }

    .radio-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .radio-item:hover {
        border-color: #667eea;
        background: #f8fafc;
    }

    .radio-item input[type="radio"] {
        margin: 0;
        accent-color: #667eea;
    }

    .radio-item input[type="radio"]:checked + label {
        color: #667eea;
        font-weight: 600;
    }

    .radio-item:has(input[type="radio"]:checked) {
        border-color: #667eea;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-bottom: 16px;
    }

    .checkbox-group input[type="checkbox"] {
        accent-color: #667eea;
        transform: scale(1.2);
    }

    .checkbox-group label {
        color: #374151;
        font-weight: 600;
        cursor: pointer;
        margin: 0;
    }

    .inventory-preview {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-top: 16px;
    }

    .inventory-preview h5 {
        color: #374151;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .inventory-preview ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .inventory-preview li {
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-weight: 500;
    }

    .inventory-preview li:last-child {
        border-bottom: none;
    }

    .add-item-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    .add-item-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .item-container {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-bottom: 16px;
        position: relative;
    }

    .remove-item-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .remove-item-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .submit-section {
        padding: 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        align-items: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        text-decoration: none;
        color: white;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(107, 114, 128, 0.3);
        text-decoration: none;
        color: white;
    }

    .btn-loading {
        opacity: 0.7;
        cursor: not-allowed;
        pointer-events: none;
    }

    .btn-loading::after {
        content: '';
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-left: 8px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .transaction-container {
            padding: 16px;
        }

        .transaction-header {
            padding: 24px;
        }

        .transaction-header h1 {
            font-size: 2rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .radio-group {
            flex-direction: column;
        }

        .submit-section {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="transaction-container">
    <!-- Transaction Header -->
    <div class="transaction-header">
        <h1>Create Laundry Transaction</h1>
    <p>Create a new laundry transaction — customer, service, and cost details</p>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert-message alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
        <div class="summary-card">
            <h4><i class="bi bi-calculator"></i> Total Cost</h4>
            <div class="summary-item">
                <span class="summary-label">Amount:</span>
                <span class="summary-value" id="totalCost">₱0.00</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="alert-message alert-error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-message alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
                <strong>Please check the following:</strong>
                <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            </div>
        </div>
    @endif

    <!-- Transaction Form -->
    <div class="transaction-wrapper">
    <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm" novalidate>
        @csrf
        <input type="hidden" name="form_submitted" value="1">
        <input type="hidden" name="amount" id="amount" value="{{ old('amount', '0.00') }}">

        @php
            $branch = auth()->user()->branch_id ? \App\Models\Branch::find(auth()->user()->branch_id) : null;
        @endphp

            <!-- Customer Information Section (with summary to the right) -->
            <div class="form-section">
                <h3><i class="bi bi-person-circle"></i> Customer Information</h3>
                <div class="customer-row">
                    <div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label><i class="bi bi-telephone"></i> Phone Number *</label>
                                <input type="text" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                @error('phone_number')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="bi bi-person"></i> Customer Name</label>
                                <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ old('customer_name') }}">
                @error('customer_name')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="bi bi-envelope"></i> Customer Email</label>
                                <input type="email" name="customer_gmail" id="customer_gmail" class="form-control" value="{{ old('customer_gmail') }}">
                @error('customer_gmail')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="bi bi-geo-alt"></i> Customer Address</label>
                                <textarea name="customer_address" id="customer_address" class="form-control" rows="2">{{ old('customer_address') }}</textarea>
                @error('customer_address')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                @enderror
                            </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const address = document.getElementById('customer_address');
                        const addressLabel = address ? address.closest('.form-group').querySelector('label') : null;

                        function updateAddressRequirement() {
                            const isDelivery = document.querySelector('input[name="transaction_type"]:checked')?.value === 'delivery';
                            if (!address) return;
                            if (isDelivery) {
                                address.setAttribute('required', 'required');
                                if (addressLabel && !addressLabel.textContent.includes('*')) addressLabel.textContent = addressLabel.textContent + ' *';
                            } else {
                                address.removeAttribute('required');
                                if (addressLabel) addressLabel.textContent = addressLabel.textContent.replace(' *', '');
                            }
                        }

                        document.querySelectorAll('input[name="transaction_type"]').forEach(r => r.addEventListener('change', updateAddressRequirement));
                        updateAddressRequirement();
                    });
                </script>
                        </div>
                    </div>

                    <!-- Summary Card (right column) -->
                    <div>
                        <div class="summary-card">
                            <h4><i class="bi bi-clipboard-data"></i> Transaction Summary</h4>
                            <div class="summary-item">
                                <span class="summary-label">Service:</span>
                                <span class="summary-value" id="summaryService">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Batches:</span>
                                <span class="summary-value" id="summaryBatches">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Date:</span>
                                <span class="summary-value" id="summaryDate">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Type:</span>
                                <span class="summary-value" id="summaryType">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Total:</span>
                                <span class="summary-value" id="summaryTotal">₱0.00</span>
                            </div>

                    @if($branch && $branch->discount_enabled && $branch->discount_percent > 0)
                                <div class="summary-item" id="summaryDiscountRow" style="display:none;">
                                    <span class="summary-label">Discounted Total:</span>
                                    <span class="summary-value" id="summaryDiscountedTotal">₱0.00</span>
                                </div>
                    @endif

                    @if (auth()->check() && auth()->user()->role === 'staff')
                                <div style="margin-top: 16px;">
                                    <button type="button" id="submitFromSummary" class="btn-primary">
                                        <i class="bi bi-plus-circle"></i> Create Transaction
                                    </button>
                                </div>
                    @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preferences Section -->
            <div class="form-section">
                <h3><i class="bi bi-gear"></i> Preferences</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="bi bi-droplet"></i> Detergent Preference</label>
                        <select name="preferences[detergent_type]" id="detergent_type" class="form-control">
            <option value="">Select Detergent Type</option>
            <option value="hypoallergenic" {{ old('preferences.detergent_type') == 'hypoallergenic' ? 'selected' : '' }}>Hypoallergenic</option>
            <option value="regular" {{ old('preferences.detergent_type') == 'regular' ? 'selected' : '' }}>Regular</option>
            <option value="fragrance-free" {{ old('preferences.detergent_type') == 'fragrance-free' ? 'selected' : '' }}>Fragrance-Free</option>
        </select>
        @error('preferences.detergent_type')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
        @enderror
                    </div>

                    <div class="form-group">
                        <label><i class="bi bi-chat-text"></i> Customer Description (Optional)</label>
                        <textarea name="customer_description" id="customer_description" class="form-control" rows="2">{{ old('customer_description') }}</textarea>
        @error('customer_description')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
        @enderror
                    </div>
                </div>
            </div>

            <!-- Schedule Section -->
            <div class="form-section">
                <h3><i class="bi bi-calendar-event"></i> Schedule</h3>
                <div class="form-group">
                    <label><i class="bi bi-truck"></i> Transaction Type *</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" name="transaction_type" id="pickupRadio" value="pickup" {{ old('transaction_type') == 'pickup' ? 'checked' : '' }}>
                            <label for="pickupRadio"><i class="bi bi-box-arrow-in-up"></i> Pickup</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="transaction_type" id="deliveryRadio" value="delivery" {{ old('transaction_type') == 'delivery' ? 'checked' : '' }}>
                            <label for="deliveryRadio"><i class="bi bi-truck"></i> Delivery</label>
                        </div>
                    </div>
        @error('transaction_type')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
        @enderror
                </div>

                <div class="form-group">
                    <label><i class="bi bi-clock"></i> Date and Time *</label>
                    <input type="datetime-local" name="date_time" id="date_time" class="form-control" value="{{ old('date_time') }}" required>
        @error('date_time')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
        @enderror
                </div>
            </div>

            <!-- Service Details Section -->
            <div class="form-section">
                <h3><i class="bi bi-gear-fill"></i> Service Details</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="bi bi-list-check"></i> Service Type *</label>
                        <select name="service_type_id" id="service_type_id" class="form-control" required>
            <option value="">Select a service</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" data-price="{{ $service->price }}" {{ old('service_type_id') == $service->id ? 'selected' : '' }}>
                    {{ $service->name }} (₱{{ number_format($service->price, 2) }})
                </option>
            @endforeach
        </select>
        @error('service_type_id')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
        @enderror
                    </div>

                    <div class="form-group">
                        <label><i class="bi bi-hash"></i> Batches *</label>
                        <input type="number" name="batches" id="batches" class="form-control" min="1" value="{{ old('batches', 1) }}" required>
        @error('batches')
                            <div class="error-message">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
        @enderror
                    </div>
                </div>

                <!-- Inventory Items Preview -->
                <div class="inventory-preview">
                    <h5><i class="bi bi-box-seam"></i> Required Inventory Items</h5>
            <div id="inventoryItemsPreview">
                @if(isset($service) && is_object($service) && method_exists($service, 'inventoryItems'))
                    @if($service->inventoryItems->count() > 0)
                        <ul>
                            @foreach($service->inventoryItems as $item)
                                <li>{{ $item->name }} - {{ $item->pivot->quantity }} {{ $item->pivot->unit }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>No inventory items required for this service.</p>
                    @endif
                @else
                    <p>Select a service type to view required inventory items.</p>
                @endif
                    </div>
            </div>
        </div>

            <!-- Additional Laundry Supplies Section -->
            <div class="form-section">
                <h3><i class="bi bi-plus-circle"></i> Additional Laundry Supplies (Optional)</h3>
        <div id="additionalItemsContainer"></div>
                <button type="button" id="addItemButton" class="add-item-btn">
                    <i class="bi bi-plus-circle"></i> Add Item
                </button>
        @if ($errors->has('additional_items.*'))
                    <div class="alert-message alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach ($errors->get('additional_items.*') as $error)
                    @foreach ($error as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                @endforeach
                        </div>
            </div>
        @endif
            </div>

            <!-- Additional Laundry Service Section -->
            <div class="form-section">
                <h3><i class="bi bi-plus-circle"></i> Additional Laundry Service (Optional)</h3>
        <div id="additionalServiceContainer"></div>
                <button type="button" id="addServiceButton" class="add-item-btn">
                    <i class="bi bi-plus-circle"></i> Add Service
                </button>
        @if ($errors->has('additional_services.*'))
                    <div class="alert-message alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach ($errors->get('additional_services.*') as $error)
                    @foreach ($error as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                @endforeach
                        </div>
            </div>
        @endif
            </div>

        @php
            $branch = auth()->user()->branch_id ? \App\Models\Branch::find(auth()->user()->branch_id) : null;
        @endphp

            <!-- Discount Section -->
        @if($branch && $branch->discount_enabled && $branch->discount_percent > 0)
                <div class="form-section">
                    <h3><i class="bi bi-percent"></i> Discount</h3>
                    <div class="checkbox-group">
            <input type="checkbox" name="apply_discount" id="apply_discount" value="1" {{ old('apply_discount', 1) ? 'checked' : '' }}>
            <label for="apply_discount">Apply Branch Discount ({{ $branch->discount_percent }}%)</label>
                    </div>

            <div id="discountedAmountContainer" style="display: {{ old('apply_discount', 1) ? 'block' : 'none' }};">
                        <div class="form-group">
                            <label><i class="bi bi-currency-dollar"></i> Discounted Amount</label>
                            <input type="text" id="discountedAmount" class="form-control" readonly>
                        </div>
                    </div>
            </div>
        @endif

            <!-- Promo Section -->
        @if($branch && $branch->promo_enabled)
                <div class="form-section">
                    <h3><i class="bi bi-gift"></i> Promo</h3>
                    <div class="checkbox-group">
            <input type="checkbox" name="apply_promo" id="apply_promo" value="1">
            <label for="apply_promo">Apply Promo</label>
                    </div>
                </div>
        @endif

            
    </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Server-rendered inventory fallbacks to ensure client can show available items even if fetch fails
window.__inventoryFallback = {!! json_encode($branch ? \App\Models\InventoryItem::where('branch_id', $branch->id)->select('id','name','unit','quantity','price','branch_id')->get() : []) !!};
window.__inventoryFallbackAll = {!! json_encode(\App\Models\InventoryItem::select('id','name','unit','quantity','price','branch_id')->get()) !!};

document.addEventListener('DOMContentLoaded', function() {
    // Form elements
    const form = document.getElementById('transactionForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    const submitFromSummaryBtn = document.getElementById('submitFromSummary');
    
    // Form submission with loading state
    form.addEventListener('submit', function(e) {
        // Client-side validation: ensure additional items quantities <= available
        const additionalItems = document.querySelectorAll('#additionalItemsContainer .item-container');
        let validationErrors = [];
        additionalItems.forEach((itemRow, idx) => {
            const select = itemRow.querySelector('.inventory-select');
            const qtyInput = itemRow.querySelector(`input[name^="additional_items"][name$="[quantity]"]`);
            if (select && select.value && qtyInput && qtyInput.value) {
                const available = select.options[select.selectedIndex] ? parseFloat(select.options[select.selectedIndex].dataset.qty || 0) : 0;
                const requested = parseFloat(qtyInput.value) || 0;
                if (requested > available) {
                    validationErrors.push(`Requested quantity for item ${idx + 1} exceeds available (${requested} > ${available}).`);
                    // mark field error
                    qtyInput.classList.add('error');
                } else {
                    qtyInput.classList.remove('error');
                }
            }
        });

        if (validationErrors.length) {
            e.preventDefault();
            // show errors inline at top of form
            const existingAlert = document.querySelector('.additional-items-error');
            if (existingAlert) existingAlert.remove();
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert-message alert-error additional-items-error';
            alertDiv.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i><div><strong>Please fix the following:</strong><ul style="margin:8px 0 0 16px;">${validationErrors.map(e => `<li>${e}</li>`).join('')}</ul></div>`;
            form.parentElement.insertBefore(alertDiv, form);
            // scroll to top of form so user sees the error
            alertDiv.scrollIntoView({behavior: 'smooth', block: 'center'});
            return false;
        }

        submitBtn.classList.add('btn-loading');
        submitBtn.disabled = true;
    });

    // Submit from summary button
    if (submitFromSummaryBtn) {
        submitFromSummaryBtn.addEventListener('click', function() {
            submitFromSummaryBtn.classList.add('btn-loading');
            submitFromSummaryBtn.disabled = true;
            form.submit();
        });
    }

    // Real-time form validation
    const requiredInputs = form.querySelectorAll('input[required], select[required]');
    requiredInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('error');
            } else {
                this.classList.remove('error');
            }
        });

        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
            }
        });
    });

    // Update summary in real-time
    function updateSummary() {
        const serviceSelect = document.getElementById('service_type_id');
        const batchesInput = document.getElementById('batches');
        const dateInput = document.getElementById('date_time');
        const transactionTypeRadios = document.querySelectorAll('input[name="transaction_type"]');
        
        // Update service
        const selectedService = serviceSelect.options[serviceSelect.selectedIndex];
        document.getElementById('summaryService').textContent = selectedService.text || '-';
        
        // Update batches
        document.getElementById('summaryBatches').textContent = batchesInput.value || '-';
        
        // Update date
        if (dateInput.value) {
            const date = new Date(dateInput.value);
            document.getElementById('summaryDate').textContent = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        } else {
            document.getElementById('summaryDate').textContent = '-';
        }
        
        // Update transaction type
        const selectedType = Array.from(transactionTypeRadios).find(radio => radio.checked);
        document.getElementById('summaryType').textContent = selectedType ? selectedType.value : '-';
        
        // Update total
        updateTotal();
    }

    // Update total calculation
    function updateTotal() {
        const serviceSelect = document.getElementById('service_type_id');
        const batchesInput = document.getElementById('batches');
        const selectedService = serviceSelect.options[serviceSelect.selectedIndex];
        // base service total
        let total = 0;
        if (selectedService && selectedService.value && batchesInput.value) {
            const price = parseFloat(selectedService.dataset.price) || 0;
            const batches = parseFloat(batchesInput.value) || 0;
            total = price * batches;
        }

        // add additional items
        const additionalItemRows = document.querySelectorAll('#additionalItemsContainer .item-container');
        additionalItemRows.forEach(row => {
            const priceInp = row.querySelector('.item-price');
            const qtyInp = row.querySelector(`input[name^="additional_items"][name$="[quantity]"]`);
            if (priceInp && priceInp.value) {
                const p = parseFloat(priceInp.value) || 0;
                total += p;
            } else if (priceInp && qtyInp && qtyInp.value) {
                // fallback: price not set but qty present and select has data-price
                total += 0;
            }
        });

        // add additional services
        const additionalServiceRows = document.querySelectorAll('#additionalServiceContainer .item-container');
        additionalServiceRows.forEach(row => {
            const priceInp = row.querySelector('input[name$="[price]"]');
            if (priceInp && priceInp.value) {
                total += parseFloat(priceInp.value) || 0;
            }
        });

        document.getElementById('summaryTotal').textContent = '₱' + total.toFixed(2);
        document.getElementById('amount').value = total.toFixed(2);

        // Update discounted total if applicable
        updateDiscountedTotal(total);
    }

    // Update discounted total
    function updateDiscountedTotal(total) {
        const discountCheckbox = document.getElementById('apply_discount');
        const discountContainer = document.getElementById('discountedAmountContainer');
        const summaryDiscountRow = document.getElementById('summaryDiscountRow');
        
        if (discountCheckbox && discountCheckbox.checked) {
            const discountPercent = {{ $branch && $branch->discount_enabled ? $branch->discount_percent : 0 }};
            const discountedAmount = total * (1 - discountPercent / 100);
            
            document.getElementById('discountedAmount').value = '₱' + discountedAmount.toFixed(2);
            document.getElementById('summaryDiscountedTotal').textContent = '₱' + discountedAmount.toFixed(2);
            
            if (summaryDiscountRow) {
                summaryDiscountRow.style.display = 'block';
            }
        } else {
            if (summaryDiscountRow) {
                summaryDiscountRow.style.display = 'none';
            }
        }
    }

    // Event listeners for summary updates
    document.getElementById('service_type_id').addEventListener('change', updateSummary);
    document.getElementById('batches').addEventListener('input', updateSummary);
    document.getElementById('date_time').addEventListener('change', updateSummary);
    
    const transactionTypeRadios = document.querySelectorAll('input[name="transaction_type"]');
    transactionTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateSummary);
    });

    // Discount checkbox handler
    const discountCheckbox = document.getElementById('apply_discount');
    if (discountCheckbox) {
        discountCheckbox.addEventListener('change', function() {
            const container = document.getElementById('discountedAmountContainer');
            if (this.checked) {
                container.style.display = 'block';
                updateDiscountedTotal(parseFloat(document.getElementById('amount').value) || 0);
            } else {
                container.style.display = 'none';
                const summaryDiscountRow = document.getElementById('summaryDiscountRow');
                if (summaryDiscountRow) {
                    summaryDiscountRow.style.display = 'none';
                }
            }
        });
    }

    // Add item functionality (use inventory select tied to branch inventory)
    const addItemButton = document.getElementById('addItemButton');
    async function fetchInventory(branchId) {
        if (!branchId) return [];
        try {
            const url = new URL('{{ route("services.inventory-items") }}', window.location.origin);
            url.searchParams.set('branch_id', branchId);
            const res = await fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            // debug
            console.debug('Fetching inventory for branch', branchId, 'status', res.status);

            if (!res.ok) {
                // log body if possible
                try { const txt = await res.text(); console.warn('Inventory fetch non-ok body:', txt); } catch (e) {}
                return [];
            }

            const data = await res.json();
            // If server returns an object with error info, log it
            if (!Array.isArray(data) && data && data.error) {
                console.warn('Inventory fetch returned error payload:', data);
            }
            return Array.isArray(data) ? data : [];
        } catch (e) {
            console.error('Failed to fetch inventory', e);
            return [];
        }
    }

    function mapInventoryToOptions(items) {
        return items.map(i => {
            // If grouped (all branches) the controller returns objects with 'branch_names'
            const branchLabel = i.branch_names && i.branch_names.length ? ` — ${i.branch_names.join(', ')}` : '';
            const unitLabel = i.unit ? ` ${i.unit}` : '';
            const qty = i.quantity ?? 0;
            const text = `${i.name}${branchLabel} — Available: ${qty}${unitLabel}`;
            const price = i.price ?? '';
            return `<option value="${i.id}" data-unit="${i.unit ?? ''}" data-qty="${qty}" data-price="${price}">${text}</option>`;
        }).join('');
    }

    if (addItemButton) {
        addItemButton.addEventListener('click', async function() {
            const container = document.getElementById('additionalItemsContainer');
            const itemCount = container.children.length;

            const itemDiv = document.createElement('div');
            itemDiv.className = 'item-container';

            // Build base structure; inventory select will be populated after fetching
            itemDiv.innerHTML = `
                <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="bi bi-box"></i> Item (choose from branch inventory)</label>
                        <select name="additional_items[${itemCount}][inventory_id]" class="form-control inventory-select" required>
                            <option value="">Loading items...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-hash"></i> Quantity</label>
                        <input type="number" name="additional_items[${itemCount}][quantity]" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-currency-dollar"></i> Price</label>
                        <input type="number" name="additional_items[${itemCount}][price]" class="form-control item-price" step="0.01" min="0" required readonly>
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-eye"></i> Available</label>
                        <input type="text" class="form-control item-available" readonly value="-">
                    </div>
                </div>
            `;

            container.appendChild(itemDiv);

            // find branch id (prefer a branch select if present on page)
            const branchSelect = document.querySelector('select[name="branch_id"], select#branch_id');
            let branchId = branchSelect ? branchSelect.value : '';
            // if no branch specified, request 'all' to list available items across branches
            branchId = branchId || '{{ $branch ? $branch->id : '' }}' || 'all';

            const selectEl = itemDiv.querySelector('.inventory-select');
            const priceInput = itemDiv.querySelector('.item-price');

            // Fetch and populate from API
            let items = await fetchInventory(branchId);
            if (!items.length && branchId !== 'all') {
                console.debug('No items for branch', branchId, 'retrying with all branches');
                items = await fetchInventory('all');
            }

            // If still no items from API, use server-rendered fallbacks embedded in the page
            if (!items.length) {
                console.debug('API returned no items; attempting server-rendered fallbacks');
                try {
                    if (branchId === 'all' || !branchId) {
                        items = window.__inventoryFallbackAll || [];
                    } else {
                        items = window.__inventoryFallback || [];
                        // if branch-specific fallback is empty but global has items, use global
                        if ((!items || !items.length) && window.__inventoryFallbackAll && window.__inventoryFallbackAll.length) {
                            console.debug('Using global inventory fallback because branch-specific fallback is empty');
                            items = window.__inventoryFallbackAll;
                        }
                    }
                } catch (e) {
                    console.error('Error reading inventory fallbacks', e);
                    items = [];
                }
            }

            if (!items || !items.length) {
                selectEl.innerHTML = '<option value="">No items available (check inventory)</option>';
            } else {
                selectEl.innerHTML = '<option value="">Select item</option>' + mapInventoryToOptions(items);
            }

            // when user picks an inventory item, auto-fill price if available (controller doesn't include price field in some responses — adjust if your InventoryItem has price)
            selectEl.addEventListener('change', function() {
                const selected = selectEl.options[selectEl.selectedIndex];
                const unit = selected ? selected.dataset.unit : '';
                // unit price stored in data-price
                const unitPrice = selected && selected.dataset.price ? parseFloat(selected.dataset.price) : 0;
                const availableQty = selected && selected.dataset.qty ? parseFloat(selected.dataset.qty) : '';

                const availableField = itemDiv.querySelector('.item-available');
                if (availableField) {
                    availableField.value = availableQty !== '' ? `${availableQty} ${unit}`.trim() : '-';
                }

                const qtyInput = itemDiv.querySelector(`input[name="additional_items[${itemCount}][quantity]"]`);
                // Set max on quantity input so user can't enter more than available
                if (qtyInput) {
                    if (availableQty !== '') {
                        qtyInput.max = availableQty;
                        // If current value exceeds max, lower it
                        if (qtyInput.value && parseFloat(qtyInput.value) > parseFloat(availableQty)) {
                            qtyInput.value = availableQty;
                        }
                    } else {
                        qtyInput.removeAttribute('max');
                    }
                }

                // Compute price = unitPrice * quantity (use current qty or 1 if empty)
                const currentQty = qtyInput && qtyInput.value ? parseFloat(qtyInput.value) : 1;
                if (priceInput) {
                    priceInput.value = (unitPrice * currentQty).toFixed(2);
                }

                // Recalculate totals
                try { updateTotal(); } catch (e) { console.debug('updateTotal missing', e); }

                // If user unselects, reset available and price
                if (!selected || !selected.value) {
                    if (availableField) availableField.value = '-';
                    if (priceInput) priceInput.value = '';
                }

                // Recompute when quantity changes
                if (qtyInput) {
                    qtyInput.addEventListener('input', function() {
                        const q = this.value ? parseFloat(this.value) : 0;
                        const max = this.max ? parseFloat(this.max) : null;
                        if (max !== null && q > max) {
                            // clamp
                            this.value = max;
                        }
                        if (priceInput) {
                            priceInput.value = (unitPrice * (this.value ? parseFloat(this.value) : 0)).toFixed(2);
                        }
                        try { updateTotal(); } catch (e) { console.debug('updateTotal missing', e); }
                    });
                }
            });
        });
    }

    // Add service functionality
    const addServiceButton = document.getElementById('addServiceButton');
    if (addServiceButton) {
        addServiceButton.addEventListener('click', function() {
            const container = document.getElementById('additionalServiceContainer');
            const serviceCount = container.children.length;
            
            const serviceDiv = document.createElement('div');
            serviceDiv.className = 'item-container';
            serviceDiv.innerHTML = `
                <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="bi bi-gear"></i> Service Name</label>
                        <select name="additional_services[${serviceCount}][service_type_id]" class="form-control service-select" required>
                            <option value="">Loading services...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="bi bi-currency-dollar"></i> Price</label>
                        <input type="number" name="additional_services[${serviceCount}][price]" class="form-control service-price" step="0.01" min="0" required readonly>
                    </div>
                </div>
            `;
            
            container.appendChild(serviceDiv);
            // populate service select from main service option list (which is branch-filtered server-side)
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
                    try { updateTotal(); } catch (e) { console.debug('updateTotal missing', e); }
                });

                if (priceInput) priceInput.addEventListener('input', function() { try { updateTotal(); } catch (e) { console.debug(e); } });
            }
        });
    }

    // Initialize summary on page load
    // Prepopulate additional items/services from old input (after validation error)
    try {
        window.__oldAdditionalItems = {!! json_encode(old('additional_items', [])) !!};
        window.__oldAdditionalServices = {!! json_encode(old('additional_services', [])) !!};
        // Simple server-side fallbacks for inventory/services in case API is not available during prepopulate
        window.__inventoryFallback = {!! json_encode(isset($inventoryItems) ? $inventoryItems->map(function($i){ return ['id'=>$i->id,'name'=>$i->name,'unit'=>$i->unit,'quantity'=>$i->quantity,'price'=>$i->price ?? 0,'branch_names'=>[]]; }) : collect([])) !!};
        window.__inventoryFallbackAll = window.__inventoryFallback;
        window.__servicesFallback = {!! json_encode(isset($services) ? $services->map(function($s){ return ['id'=>$s->id,'name'=>$s->name,'price'=>$s->price]; }) : collect([])) !!};

        (function prepopulateFromOld() {
            try {
                const oldItems = window.__oldAdditionalItems || [];
                const oldServices = window.__oldAdditionalServices || [];
                const itemsContainer = document.getElementById('additionalItemsContainer');
                const servicesContainer = document.getElementById('additionalServiceContainer');

                if (oldItems && oldItems.length && itemsContainer) {
                    oldItems.forEach((it, idx) => {
                        // build same DOM structure as add handler but populate immediately from fallbacks
                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'item-container';
                        itemDiv.innerHTML = `
                            <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                                <i class="bi bi-x"></i>
                            </button>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="bi bi-box"></i> Item (choose from branch inventory)</label>
                                    <select name="additional_items[${idx}][inventory_id]" class="form-control inventory-select" required>
                                        <option value="">Select item</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label><i class="bi bi-hash"></i> Quantity</label>
                                    <input type="number" name="additional_items[${idx}][quantity]" class="form-control" min="1" required>
                                </div>
                                <div class="form-group">
                                    <label><i class="bi bi-currency-dollar"></i> Price</label>
                                    <input type="number" name="additional_items[${idx}][price]" class="form-control item-price" step="0.01" min="0" required>
                                </div>
                                <div class="form-group">
                                    <label><i class="bi bi-eye"></i> Available</label>
                                    <input type="text" class="form-control item-available" readonly value="-">
                                </div>
                            </div>
                        `;

                        itemsContainer.appendChild(itemDiv);

                        const selectEl = itemDiv.querySelector('.inventory-select');
                        const priceInput = itemDiv.querySelector('.item-price');
                        const qtyInput = itemDiv.querySelector(`input[name="additional_items[${idx}][quantity]"]`);
                        const availableField = itemDiv.querySelector('.item-available');

                        // populate options from server fallback
                        const items = window.__inventoryFallback || window.__inventoryFallbackAll || [];
                        if (items && items.length) {
                            selectEl.innerHTML = '<option value="">Select item</option>' + items.map(i => `<option value="${i.id}" data-unit="${i.unit}" data-qty="${i.quantity}" data-price="${i.price}">${i.name}</option>`).join('');
                        } else {
                            selectEl.innerHTML = '<option value="">No items available</option>';
                        }

                        if (it.inventory_id) {
                            if (qtyInput) qtyInput.value = it.quantity || 1;
                            selectEl.value = it.inventory_id;
                            const sel = selectEl.options[selectEl.selectedIndex];
                            const availableQty = sel ? (sel.dataset.qty ? parseFloat(sel.dataset.qty) : '') : '';
                            const unit = sel ? sel.dataset.unit : '';
                            const unitPrice = sel && sel.dataset.price ? parseFloat(sel.dataset.price) : 0;
                            if (availableField) availableField.value = availableQty !== '' ? `${availableQty} ${unit}`.trim() : '-';
                            if (priceInput) priceInput.value = (unitPrice * (qtyInput && qtyInput.value ? parseFloat(qtyInput.value) : 1)).toFixed(2);
                        }
                    });
                }

                if (oldServices && oldServices.length && servicesContainer) {
                    oldServices.forEach((s, idx) => {
                        const serviceDiv = document.createElement('div');
                        serviceDiv.className = 'item-container';
                        serviceDiv.innerHTML = `
                            <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">
                                <i class="bi bi-x"></i>
                            </button>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="bi bi-gear"></i> Service Name</label>
                                    <select name="additional_services[${idx}][service_type_id]" class="form-control service-select" required>
                                        <option value="">Select service</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label><i class="bi bi-currency-dollar"></i> Price</label>
                                    <input type="number" name="additional_services[${idx}][price]" class="form-control service-price" step="0.01" min="0" required>
                                </div>
                            </div>
                        `;
                        servicesContainer.appendChild(serviceDiv);

                        const sel = serviceDiv.querySelector('.service-select');
                        const priceInput = serviceDiv.querySelector('.service-price');
                        const services = window.__servicesFallback || [];
                        if (services && services.length) {
                            sel.innerHTML = '<option value="">Select service</option>' + services.map(sv => `<option value="${sv.id}" data-price="${sv.price}">${sv.name}</option>`).join('');
                        }
                        if (s.service_type_id) {
                            sel.value = s.service_type_id;
                            if (priceInput) priceInput.value = s.price || '';
                        }
                    });
                }
            } catch (e) {
                console.error('Prepopulation failed', e);
            }
        })();

    } catch (e) {
        console.error('Old input embedding failed', e);
    }

    updateSummary();
});
</script>
@endsection