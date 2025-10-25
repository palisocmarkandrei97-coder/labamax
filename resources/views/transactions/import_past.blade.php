@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Import Past Laundry Transactions (2024)</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('transactions.importPast') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">CSV File</label>
                            <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                            <div class="form-text">Download a template <a href="{{ route('transactions.downloadTemplate') }}">here</a>.</div>
                        </div>
                        <button type="submit" class="btn btn-success">Import Data</button>
                    </form>
                    <hr>
                    <h6>Add New Service Type</h6>
                    <form method="POST" action="{{ route('serviceTypes.storeFromImport') }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-6 mb-2">
                                <label for="service_name" class="form-label">Service Name</label>
                                <input type="text" class="form-control" id="service_name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="service_price" class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" id="service_price" name="price" required>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="service_description" class="form-label">Description</label>
                                <textarea class="form-control" id="service_description" name="description"></textarea>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="branch_ids" class="form-label">Branch</label>
                                <select class="form-select" id="branch_ids" name="branch_ids[]" multiple required>
                                    <option value="all">Select All Branches</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple branches.</small>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning mt-2">Add Service</button>
                    </form>
                    <hr>
                    <h6>Manual Entry</h6>
                    <form method="POST" action="{{ route('transactions.importPastManual') }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-6 mb-2">
                                <label for="created_at" class="form-label">Created At</label>
                                <input type="datetime-local" class="form-control" id="created_at" name="created_at" value="{{ old('created_at', '2024-01-01T00:00') }}" required>
                                <small class="form-text text-muted">Date the transaction was created (e.g., in 2024).</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="transaction_date" class="form-label">Transaction Date</label>
                                <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', '2024-01-01') }}" required>
                                <small class="form-text text-muted">Date the transaction was made in 2024.</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="customer_name" class="form-label">Customer Name</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="service_type_id" class="form-label">Service Type</label>
                                <select class="form-select" id="service_type_id" name="service_type_id" required>
                                    @foreach($serviceTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('service_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }} @if($type->branch) - {{ $type->branch->name }} @endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="batches" class="form-label">Batches</label>
                                <input type="number" class="form-control" id="batches" name="batches" value="{{ old('batches') }}" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Finished" {{ old('status') == 'Finished' ? 'selected' : '' }}>Finished</option>
                                    <option value="Delivered" {{ old('status') == 'Delivered' ? 'selected' : '' }}>Delivered (will be marked as delivered)</option>
                                    <option value="Picked Up" {{ old('status') == 'Picked Up' ? 'selected' : '' }}>Picked Up (will be marked as picked up)</option>
                                    <option value="Canceled" {{ old('status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                </select>
                                <small class="form-text text-muted">Choose <b>Delivered</b> or <b>Picked Up</b> to mark the transaction as delivered or picked up.</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="pickup_date" class="form-label">Pickup Date</label>
                                <input type="datetime-local" class="form-control" id="pickup_date" name="pickup_date" value="{{ old('pickup_date') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="delivery_date" class="form-label">Delivery Date</label>
                                <input type="datetime-local" class="form-control" id="delivery_date" name="delivery_date" value="{{ old('delivery_date') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="actual_pickup_date" class="form-label">Actual Pickup Date</label>
                                <input type="datetime-local" class="form-control" id="actual_pickup_date" name="actual_pickup_date" value="{{ old('actual_pickup_date') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="actual_delivery_date" class="form-label">Actual Delivery Date</label>
                                <input type="datetime-local" class="form-control" id="actual_delivery_date" name="actual_delivery_date" value="{{ old('actual_delivery_date') }}">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label class="form-label">Additional Laundry Services (Optional)</label>
                                <div id="additionalServiceContainer"></div>
                                <button type="button" id="addServiceButton" class="btn btn-modern mt-2" title="Add a new additional service">Add Service</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Add Transaction</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const additionalServiceContainer = document.getElementById('additionalServiceContainer');
    const addServiceButton = document.getElementById('addServiceButton');
    let serviceTypes = @json($serviceTypes);

    function addAdditionalServiceRow(serviceTypeId = '', price = '', note = '') {
        const index = additionalServiceContainer.querySelectorAll('.additional-service-row').length;
        const row = document.createElement('div');
        row.className = 'row mb-2 additional-service-row';
        row.innerHTML = `
            <div class="col-md-4">
                <select class="form-select service-type-select" name="additional_services[${index}][service_type_id]" required>
                    <option value="">Select Service</option>
                    ${serviceTypes.map(service => `<option value="${service.id}" data-price="${service.price}" ${serviceTypeId == service.id ? 'selected' : ''}>${service.name} (₱${parseFloat(service.price).toFixed(2)})</option>`).join('')}
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control price-input" name="additional_services[${index}][price]" value="${price}" placeholder="Price" min="0.01" step="0.01" required readonly>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="additional_services[${index}][note]" value="${note}" placeholder="Note (optional)">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-remove-service" title="Remove service"><i class="bi bi-trash"></i></button>
            </div>
        `;
        additionalServiceContainer.appendChild(row);
        const select = row.querySelector('.service-type-select');
        const priceInput = row.querySelector('.price-input');
        select.addEventListener('change', function() {
            priceInput.value = select.selectedOptions[0].getAttribute('data-price') || '';
        });
        priceInput.readOnly = true;
        row.querySelector('.btn-remove-service').addEventListener('click', function() {
            row.remove();
        });
    }
    addServiceButton.addEventListener('click', () => addAdditionalServiceRow());
</script>
@endsection