@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Medicine Catalog</h2>
    <form method="GET" class="d-flex" style="max-width: 320px;">
        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control me-2" placeholder="Search medicines...">
        <button class="btn btn-outline-secondary">Search</button>
    </form>
</div>

<div class="row g-4">
    @forelse ($medicines as $medicine)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $medicine->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($medicine->description, 90) }}</p>
                    <p class="fw-bold mb-1">${{ number_format($medicine->price, 2) }}</p>
                    <p class="small {{ $medicine->stock > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $medicine->stock > 0 ? $medicine->stock.' in stock' : 'Out of stock' }}
                    </p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('medicines.show', $medicine) }}" class="btn btn-outline-primary btn-sm">Details</a>
                        @auth
                            <form method="POST" action="{{ route('cart.add', $medicine->id) }}">
                                @csrf
                                <button class="btn btn-primary btn-sm" {{ $medicine->stock <= 0 ? 'disabled' : '' }}>
                                    Add to Cart
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login to buy</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No medicines match your search.</div>
    @endforelse
</div>

<div class="mt-4">
    {{ $medicines->links() }}
</div>
@endsection
