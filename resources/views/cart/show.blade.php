@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Your Cart</h2>
    @if (session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach (session('cart') as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>${{ $item['price'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>${{ $subtotal }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @php $total += $subtotal; @endphp
                @endforeach
            </tbody>
        </table>
        <div class="text-end">
            <p><strong>Total:</strong> ${{ $total }}</p>
            <form method="POST" action="{{ route('checkout') }}">
                @csrf
                <button class="btn btn-success">Place Order</button>
            </form>
        </div>
    @else
        <div class="alert alert-warning">Your cart is empty.</div>
    @endif
</div>
@endsection