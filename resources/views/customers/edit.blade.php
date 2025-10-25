@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="container py-4 px-3 px-md-5">
    <h2 class="fw-bold text-dark mb-4">
        <i class="bi bi-person-lines-fill me-2 text-primary"></i> Edit Customer
    </h2>
    <div class="card shadow-sm border-0 rounded-4 animate__animated animate__fadeInUp">
        <div class="card-header bg-light text-dark rounded-top-4 py-3">
            <h5 class="mb-0 fw-semibold">Customer Details</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}" required>
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="gmail" class="form-label fw-semibold">Email</label>
                        <input type="email" name="gmail" id="gmail" class="form-control @error('gmail') is-invalid @enderror" value="{{ old('gmail', $customer->gmail) }}">
                        @error('gmail') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">Address</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $customer->address) }}">
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="preferences_detergent_type" class="form-label fw-semibold">Detergent Preference</label>
                        <select name="preferences[detergent_type]" id="preferences_detergent_type" class="form-select">
                            <option value="">Select Detergent Type</option>
                            <option value="hypoallergenic" {{ old('preferences.detergent_type', $customer->preferences['detergent_type'] ?? '') == 'hypoallergenic' ? 'selected' : '' }}>Hypoallergenic</option>
                            <option value="regular" {{ old('preferences.detergent_type', $customer->preferences['detergent_type'] ?? '') == 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="fragrance-free" {{ old('preferences.detergent_type', $customer->preferences['detergent_type'] ?? '') == 'fragrance-free' ? 'selected' : '' }}>Fragrance-Free</option>
                        </select>
                        @error('preferences.detergent_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end gap-3">
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection