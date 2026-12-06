@extends('layouts.storefront')

@section('title', 'Secure Checkout — SHOPNOVA')

@push('head')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endpush

@section('content')
<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="{
        shippingMethodId: '{{ $shippingMethods->first()?->id }}',
        paymentMethod: 'razorpay',
        pinCode: '{{ old('pin_code', $defaultAddress?->pin_code ?? '') }}',
        totals: @js($totals),
        submitting: false,
        demoModal: false,
        demoPayload: null,
        errorMsg: '',
        async recalculate() {
            const res = await fetch('{{ route('checkout.calculate') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    shipping_method_id: this.shippingMethodId,
                    payment_method: this.paymentMethod,
                    pin_code: this.pinCode
                })
            });
            const data = await res.json();
            if (data.totals) this.totals = data.totals;
        },
        fillAddress(addr) {
            document.querySelector('[name=full_name]').value = addr.full_name;
            document.querySelector('[name=email]').value = addr.email;
            document.querySelector('[name=phone]').value = addr.phone;
            document.querySelector('[name=address_line_1]').value = addr.address_line_1;
            document.querySelector('[name=address_line_2]').value = addr.address_line_2 || '';
            document.querySelector('[name=city]').value = addr.city;
            document.querySelector('[name=state]').value = addr.state;
            document.querySelector('[name=pin_code]').value = addr.pin_code;
            this.pinCode = addr.pin_code;
            this.recalculate();
        },
        async submitCheckout(e) {
            this.submitting = true;
            this.errorMsg = '';
            const form = e.target;
            const formData = new FormData(form);
            try {
                const res = await fetch('{{ route('checkout.place-order') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: formData
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorMsg = data.message || Object.values(data.errors || {}).flat()[0] || 'Checkout validation failed.';
                    this.submitting = false;
                    return;
                }
                if (data.payment_method === 'cod') {
                    window.location.href = data.redirect_url;
                    return;
                }
                if (data.razorpay.is_demo_mode) {
                    this.demoPayload = data;
                    this.demoModal = true;
                    this.submitting = false;
                    return;
                }
                const options = {
                    key: data.razorpay.key,
                    amount: data.razorpay.amount,
                    currency: data.razorpay.currency,
                    name: data.razorpay.name,
                    description: data.razorpay.description,
                    order_id: data.razorpay.order_id,
                    prefill: data.razorpay.prefill,
                    theme: { color: '#6C4CF1' },
                    handler: async (resp) => {
                        await this.verifyPayment(data.order_number, resp.razorpay_order_id, resp.razorpay_payment_id, resp.razorpay_signature, data.verify_url);
                    }
                };
                const rzp = new Razorpay(options);
                rzp.open();
                this.submitting = false;
            } catch (err) {
                this.errorMsg = 'Something went wrong while placing your order.';
                this.submitting = false;
            }
        },
        async verifyPayment(orderNumber, rzpOrderId, rzpPaymentId, rzpSignature, verifyUrl) {
            const res = await fetch(verifyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    order_number: orderNumber,
                    razorpay_order_id: rzpOrderId,
                    razorpay_payment_id: rzpPaymentId,
                    razorpay_signature: rzpSignature
                })
            });
            const data = await res.json();
            if (res.ok && data.redirect_url) {
                window.location.href = data.redirect_url;
            } else {
                this.errorMsg = data.message || 'Signature verification failed.';
            }
        }
    }"
>
    <h1 class="text-3xl font-extrabold text-[#202334] mb-6">Secure Indian Checkout</h1>

    <div x-show="errorMsg" x-cloak class="mb-5 rounded-xl bg-[#FF6B6B]/15 border border-[#FF6B6B]/40 text-[#9c2424] px-4 py-3 text-sm font-semibold" x-text="errorMsg"></div>

    @if($addresses->isNotEmpty())
        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Saved Delivery Addresses</p>
            <div class="flex flex-wrap gap-3">
                @foreach($addresses as $addr)
                    <button type="button" @click='fillAddress(@json($addr))' class="nova-card px-4 py-2.5 text-left hover:border-[#6C4CF1] text-xs">
                        <span class="font-extrabold text-[#6C4CF1] block">{{ $addr->label }} — {{ $addr->full_name }}</span>
                        <span class="text-slate-500">{{ $addr->city }}, {{ $addr->state }} {{ $addr->pin_code }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <form @submit.prevent="submitCheckout" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf
        <div class="lg:col-span-7 space-y-6">
            <div class="nova-card p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-[#202334]">1. Delivery Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Full Name *</label>
                        <input type="text" name="full_name" required value="{{ old('full_name', $defaultAddress?->full_name ?? auth()->user()?->name) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Email *</label>
                        <input type="email" name="email" required value="{{ old('email', $defaultAddress?->email ?? auth()->user()?->email) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Mobile Number *</label>
                        <input type="text" name="phone" required value="{{ old('phone', $defaultAddress?->phone ?? auth()->user()?->phone) }}" placeholder="9876543210" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">PIN Code *</label>
                        <input type="text" name="pin_code" required x-model="pinCode" @change="recalculate()" placeholder="560038" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Address Line 1 *</label>
                    <input type="text" name="address_line_1" required value="{{ old('address_line_1', $defaultAddress?->address_line_1) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Address Line 2 (Landmark / Apartment)</label>
                    <input type="text" name="address_line_2" value="{{ old('address_line_2', $defaultAddress?->address_line_2) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">City *</label>
                        <input type="text" name="city" required value="{{ old('city', $defaultAddress?->city) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">State *</label>
                        <input type="text" name="state" required value="{{ old('state', $defaultAddress?->state) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Country</label>
                        <input type="text" name="country" value="India" readonly class="w-full rounded-xl bg-slate-100 border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                @auth
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="save_address" value="1" class="rounded text-[#6C4CF1]">
                        Save this address to my address book
                    </label>
                @endauth
            </div>

            {{-- Shipping Method --}}
            <div class="nova-card p-6 space-y-3">
                <h2 class="text-lg font-extrabold text-[#202334]">2. Shipping Method</h2>
                @foreach($shippingMethods as $method)
                    <label class="flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition" :class="shippingMethodId == '{{ $method->id }}' ? 'border-[#6C4CF1] bg-[#6C4CF1]/5' : 'border-slate-200'">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="shipping_method_id" value="{{ $method->id }}" x-model="shippingMethodId" @change="recalculate()" class="text-[#6C4CF1]">
                            <div>
                                <p class="font-bold text-sm text-[#202334]">{{ $method->name }}</p>
                                <p class="text-xs text-slate-500">{{ $method->description }}</p>
                            </div>
                        </div>
                        <span class="font-extrabold text-sm text-[#202334]">₹{{ number_format((float) $method->rate, 0) }}</span>
                    </label>
                @endforeach
            </div>

            {{-- Payment Method --}}
            <div class="nova-card p-6 space-y-3">
                <h2 class="text-lg font-extrabold text-[#202334]">3. Payment Method</h2>
                <label class="flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition" :class="paymentMethod === 'razorpay' ? 'border-[#6C4CF1] bg-[#6C4CF1]/5' : 'border-slate-200'">
                    <div class="flex items-center gap-3">
                        <input type="radio" name="payment_method" value="razorpay" x-model="paymentMethod" @change="recalculate()" class="text-[#6C4CF1]">
                        <div>
                            <p class="font-bold text-sm text-[#202334]">Razorpay (UPI, Cards, NetBanking, Wallets)</p>
                            <p class="text-xs text-slate-500">Instant confirmation with bank-grade signature verification</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-[#27C99A]/15 text-[#137b5b] text-xs font-extrabold">RECOMMENDED</span>
                </label>

                @if($codEnabled)
                    <label class="flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition" :class="paymentMethod === 'cod' ? 'border-[#6C4CF1] bg-[#6C4CF1]/5' : 'border-slate-200'">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" @change="recalculate()" class="text-[#6C4CF1]">
                            <div>
                                <p class="font-bold text-sm text-[#202334]">Cash on Delivery (COD)</p>
                                <p class="text-xs text-slate-500">Pay via cash or UPI at delivery (orders up to ₹{{ number_format($codMax, 0) }})</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-600">+₹{{ number_format($codFee, 0) }} fee</span>
                    </label>
                @endif
            </div>
        </div>

        {{-- Summary --}}
        <div class="lg:col-span-5">
            <div class="nova-card p-6 sticky top-28 space-y-4">
                <h2 class="text-lg font-extrabold text-[#202334]">Order Review ({{ $cart->items->sum('quantity') }} items)</h2>
                <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto pr-1">
                    @foreach($cart->items as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="font-bold text-[#202334] truncate">{{ $item->product->name }}</p>
                                <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} {{ $item->variant ? '• '.$item->variant->name : '' }}</p>
                            </div>
                            <span class="font-bold shrink-0">₹{{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-[#202334]" x-text="'₹' + Number(totals.subtotal).toFixed(2)"></span>
                    </div>
                    <template x-if="Number(totals.discount) > 0">
                        <div class="flex justify-between text-[#148765]">
                            <span>Discount</span>
                            <span class="font-bold" x-text="'-₹' + Number(totals.discount).toFixed(2)"></span>
                        </div>
                    </template>
                    <div class="flex justify-between text-slate-600">
                        <span>GST (CGST + SGST)</span>
                        <span class="font-bold text-[#202334]" x-text="'₹' + Number(totals.tax).toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping</span>
                        <span class="font-bold text-[#202334]" x-text="Number(totals.shipping) === 0 ? 'FREE' : '₹' + Number(totals.shipping).toFixed(2)"></span>
                    </div>
                    <template x-if="Number(totals.cod_fee) > 0">
                        <div class="flex justify-between text-slate-600">
                            <span>COD Handling Fee</span>
                            <span class="font-bold text-[#202334]" x-text="'₹' + Number(totals.cod_fee).toFixed(2)"></span>
                        </div>
                    </template>
                    <div class="pt-3 border-t border-slate-200 flex justify-between text-xl font-black text-[#202334]">
                        <span>Grand Total</span>
                        <span x-text="'₹' + Number(totals.total).toFixed(2)"></span>
                    </div>
                </div>

                <button type="submit" :disabled="submitting" class="nova-btn-primary w-full py-4 text-base">
                    <span x-show="!submitting">Complete Order</span>
                    <span x-show="submitting">Processing...</span>
                </button>
            </div>
        </div>
    </form>

    {{-- Razorpay Sandbox Modal when demo keys are active --}}
    <div x-show="demoModal" x-cloak class="fixed inset-0 z-50 bg-[#202334]/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl space-y-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#6C4CF1] text-white font-black flex items-center justify-center">R</div>
                    <div>
                        <p class="font-extrabold text-sm text-[#202334]">Razorpay Sandbox Checkout</p>
                        <p class="text-xs text-slate-500" x-text="demoPayload?.order_number"></p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-[#FFBF47]/20 text-[#9c6900] text-[10px] font-extrabold">TEST MODE</span>
            </div>
            <div class="p-4 rounded-2xl bg-[#F5F6FA]">
                <p class="text-xs text-slate-500">Payable Amount</p>
                <p class="text-2xl font-black text-[#202334]" x-text="'₹' + (demoPayload ? (demoPayload.razorpay.amount / 100).toFixed(2) : '0.00')"></p>
            </div>
            <p class="text-xs text-slate-500">Clicking Authorize will complete HMAC-SHA256 signature verification on the Laravel server.</p>
            <div class="flex gap-3">
                <button
                    type="button"
                    @click="verifyPayment(demoPayload.order_number, demoPayload.razorpay.order_id, demoPayload.razorpay.demo_payment_id, demoPayload.razorpay.demo_signature, demoPayload.verify_url)"
                    class="nova-btn-primary flex-1 py-3"
                >
                    Authorize & Verify Payment
                </button>
                <button type="button" @click="demoModal = false" class="px-4 py-3 rounded-xl bg-slate-100 text-sm font-bold">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection
