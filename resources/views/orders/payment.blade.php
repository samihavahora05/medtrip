@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Complete Your Payment</h2>
        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Order #{{ $order->id }}</strong></p>
                <p>Total Amount: <strong>${{ number_format($order->total, 2) }}</strong></p>
                <p class="text-muted small">You'll be redirected to Razorpay's secure checkout to complete this payment.</p>
            </div>
        </div>

        <button id="rzp-button" class="btn btn-primary btn-lg w-100">Pay with Razorpay</button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        key: "{{ $razorpayKey }}",
        amount: {{ (int) round($order->total * 100) }},
        currency: "INR",
        name: "Medtrip",
        description: "Order #{{ $order->id }}",
        order_id: "{{ $razorpayOrderId }}",
        handler: function (response) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('payment.callback') }}";

            const fields = {
                _token: "{{ csrf_token() }}",
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id: response.razorpay_order_id,
                razorpay_signature: response.razorpay_signature,
            };

            for (const key in fields) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        },
        theme: { color: "#0d6efd" }
    };

    const rzp = new Razorpay(options);
    document.getElementById('rzp-button').onclick = function (e) {
        e.preventDefault();
        rzp.open();
    };
</script>
@endsection
