@extends('layouts.storefront')

@section('title', 'Complete Payment — SHOPNOVA')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="nova-card p-8 space-y-5 text-center">
        <h1 class="text-2xl font-extrabold text-[#202334]">Complete Razorpay Payment</h1>
        <p class="text-sm text-slate-500">Order #{{ $order->order_number }} • Payable: <strong>₹{{ number_format((float) $order->total, 2) }}</strong></p>

        @if($gatewayData['is_demo_mode'])
            <form action="{{ route('checkout.razorpay.verify') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="order_number" value="{{ $order->order_number }}">
                <input type="hidden" name="razorpay_order_id" value="{{ $gatewayData['gateway_order_id'] }}">
                <input type="hidden" name="razorpay_payment_id" value="pay_demo_{{ $order->id }}">
                <input type="hidden" name="razorpay_signature" value="{{ hash_hmac('sha256', $gatewayData['gateway_order_id'].'|pay_demo_'.$order->id, (string) config('services.razorpay.secret')) }}">
                <button type="submit" class="nova-btn-primary w-full py-3">Verify & Complete Payment (Sandbox)</button>
            </form>
        @endif
    </div>
</div>
@endsection
