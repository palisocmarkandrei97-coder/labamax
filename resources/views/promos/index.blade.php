@extends('layouts.app')

@section('title', 'Promo Management')

@section('content')
<div class="container">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <h2>Promos</h2>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant')
        <button id="openAddPromoModal" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Promo</button>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Description</th>
                    <th>Free?</th>
                    <th>Active</th>
                    <th>Branch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($promos as $promo)
                <tr>
                    <td>{{ $promo->code }}</td>
                    <td>{{ $promo->description }}</td>
                    <td>{{ $promo->is_free ? 'Yes' : 'No' }}</td>
                    <td>{{ $promo->active ? 'Active' : 'Inactive' }}</td>
                    <td>{{ $promo->branch ? $promo->branch->name : 'All Branches' }}</td>
                    <td>
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant')
                        <a href="{{ route('promos.edit', $promo->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('promos.destroy', $promo->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Promo Modal (to be implemented) -->
@endsection
