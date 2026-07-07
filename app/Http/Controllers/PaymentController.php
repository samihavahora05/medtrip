<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    /**
     * Show the Razorpay checkout page for a pending order.
     */
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.index')->with('success', 'This order is already paid.');
        }

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        // Razorpay expects the amount in the smallest currency unit (paise for INR)
        $razorpayOrder = $api->order->create([
            'receipt' => 'order_'.$order->id,
            'amount' => (int) round($order->total * 100),
            'currency' => 'INR',
        ]);

        $order->update(['razorpay_order_id' => $razorpayOrder['id']]);

        return view('orders.payment', [
            'order' => $order,
            'razorpayOrderId' => $razorpayOrder['id'],
            'razorpayKey' => config('services.razorpay.key'),
        ]);
    }

    /**
     * Verify the Razorpay payment signature and mark the order as paid.
     */
    public function callback(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->firstOrFail();
        abort_unless($order->user_id === auth()->id(), 403);

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            $order->update([
                'payment_status' => 'paid',
                'razorpay_payment_id' => $request->razorpay_payment_id,
            ]);

            return redirect()->route('orders.index')->with('success', 'Payment successful! Your order is confirmed.');
        } catch (\Exception $e) {
            return redirect()->route('payment.show', $order->id)
                ->with('error', 'Payment verification failed. Please try again.');
        }
    }
}
