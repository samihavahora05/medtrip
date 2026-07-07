@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>{{ $medicine->name }}</h2>
        <p class="text-muted">{{ $medicine->description ?? 'No description available.' }}</p>
        <h4 class="text-primary">${{ number_format($medicine->price, 2) }}</h4>
        <p class="{{ $medicine->stock > 0 ? 'text-success' : 'text-danger' }}">
            {{ $medicine->stock > 0 ? $medicine->stock.' units in stock' : 'Currently out of stock' }}
        </p>

        @auth
            <form method="POST" action="{{ route('cart.add', $medicine->id) }}">
                @csrf
                <button class="btn btn-primary" {{ $medicine->stock <= 0 ? 'disabled' : '' }}>
                    Add to Cart
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login to purchase</a>
        @endauth

        <a href="{{ route('medicines.index') }}" class="btn btn-link">&larr; Back to catalog</a>
    </div>
</div>
@endsection
