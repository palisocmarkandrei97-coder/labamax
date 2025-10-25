@extends('layouts.app')

@section('title', 'Respond to Complaint')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">Respond to Complaint</h6>
        </div>
        <div class="card-body">
            <p><strong>Complaint:</strong> {{ $complaint->complaint_text }}</p>
            <form action="{{ route('complaints.submitResponse', [$transaction->id, $complaint->id]) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="response" class="form-label">Response</label>
                    <textarea name="response" id="response" class="form-control" rows="4" required>{{ old('response', $complaint->response) }}</textarea>
                    @error('response')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="Pending" {{ $complaint->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="Closed" {{ $complaint->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Submit Response</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection