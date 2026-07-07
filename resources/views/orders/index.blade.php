@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Your Orders</h2>
    @foreach ($orders as $order)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Order #{{ $order->id }}</strong> — {{ $order->created_at->format('d M Y H:i') }}
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach (json_decode($order->items, true) as $item)
                        <li class="list-group-item">
                            {{ $item['name'] }} x {{ $item['quantity'] }} — ${{ $item['price'] }}
                        </li>
                    @endforeach
                </ul>
                <p class="mt-2"><strong>Total:</strong> ${{ $order->total }}</p>
            </div>
        </div>
    @endforeach

    @if ($orders->isEmpty())
        <div class="alert alert-info">You haven't placed any orders yet.</div>
    @endif
</div>
@endsection