@extends('layouts.app')

@section('styles')

@endsection

@section('content')
<div class="container my-3">
    @if(auth()->user()->role === 'staff' && 
        isset($transaction) && 
        in_array($transaction->status, ['Finished', 'Delivered', 'Picked Up', 'Canceled']) && 
        $transaction->branch_id === auth()->user()->branch_id)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white border-bottom d-flex align-items-center py-2">
                <i class="bi bi-exclamation-circle text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Submit a Complaint for Transaction #{{ $transaction->id }}</h6>
            </div>
            <div class="card-body py-2">
                <form action="{{ route('transactions.createComplaint', $transaction->id) }}" method="POST" id="complaintForm">
                    @csrf
                    <div class="mb-3">
                        <label for="complaint" class="form-label">Complaint Details</label>
                        <textarea name="complaint" id="complaint" class="form-control" rows="5" required></textarea>
                        @error('complaint')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Submit Complaint</button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Complaints List -->
    <div class="card shadow-sm border-0 mb-3 mt-4">
        <div class="card-header bg-white border-bottom d-flex align-items-center py-2">
            <i class="bi bi-list-ul text-primary me-2"></i>
            <h6 class="mb-0 fw-semibold">Complaints for Transaction #{{ $transaction->id }}</h6>
        </div>
        <div class="card-body py-2">
            @if($transaction->complaints && $transaction->complaints->count())
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Complaint</th>
                            <th>Status</th>
                            <th>Response</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->complaints as $complaint)
                            <tr>
                                <td>{{ $complaint->complaint_text }}</td>
                                <td>
                                    <span class="badge rounded-pill @switch($complaint->status)
                                        @case('Pending') bg-warning text-dark @break
                                        @case('Resolved') bg-success @break
                                        @default bg-secondary
                                    @endswitch">
                                        {{ $complaint->status }}
                                    </span>
                                </td>
                                <td>{{ $complaint->response ?? 'No response' }}</td>
                                <td>{{ $complaint->created_at ? $complaint->created_at->format('Y-m-d H:i') : '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-muted fst-italic">No complaints for this transaction.</div>
            @endif
        </div>
    </div>

    <!-- Back Button -->
    <div class="d-flex flex-column flex-md-row gap-2 mt-2">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center gap-1 w-100 w-md-auto" data-bs-toggle="tooltip" title="Return to transactions list">
            <i class="bi bi-arrow-left-circle"></i> Back
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Handle complaint form submission via AJAX
    document.getElementById('complaintForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        console.log('Submitting complaint form');
        const form = this;
        const formData = new FormData(form);
        const errorContainer = form.querySelector('.mb-3');

        // Clear previous errors
        const existingError = errorContainer.querySelector('.text-danger');
        if (existingError) existingError.remove();

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        })
        .then(response => {
            console.log('Complaint submission response status:', response.status);
            if (!response.ok) {
                return response.json().then(errorData => {
                    throw new Error(errorData.error || 'Request failed');
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Complaint submission response:', data);
            if (data.success) {
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert simple-success-alert';
                alert.textContent = data.message;
                document.querySelector('.container').prepend(alert);
                setTimeout(() => alert.remove(), 4000);
                // Redirect back to transaction show page with modal trigger after a delay
                setTimeout(() => {
                    window.location.href = '{{ route('transactions.show', $transaction->id) }}?openModal=true';
                }, 2000);
            } else {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'text-danger small';
                errorDiv.textContent = data.error || 'An error occurred';
                errorContainer.appendChild(errorDiv);
            }
        })
        .catch(error => {
            console.error('Error submitting complaint:', error);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'text-danger small';
            errorDiv.textContent = error.message || 'Failed to submit complaint. Please try again.';
            errorContainer.appendChild(errorDiv);
        });
    });
});
</script>
@endsection