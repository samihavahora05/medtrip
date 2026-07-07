@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-4">
        <h1 class="display-5 fw-bold">Welcome to Medtrip</h1>
        <p class="col-md-8 fs-5">
            Your trusted online medicine store. Browse our catalog, add medicines to your cart,
            and check out securely with Razorpay.
        </p>
        <a href="{{ route('medicines.index') }}" class="btn btn-primary btn-lg">Browse Medicines</a>
    </div>
</div>

<h3 class="mb-3">Featured Medicines</h3>
<div class="row g-4">
    @forelse ($featured as $medicine)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $medicine->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($medicine->description, 80) }}</p>
                    <p class="fw-bold">${{ number_format($medicine->price, 2) }}</p>
                    <a href="{{ route('medicines.show', $medicine) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No medicines available yet. Check back soon.</p>
    @endforelse
</div>
@endsection
