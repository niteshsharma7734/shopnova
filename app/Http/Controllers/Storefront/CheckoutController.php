<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected RazorpayService $razorpayService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Add items to your cart before proceeding to checkout.');
        }

        $shippingMethods = ShippingMethod::active()->get();
        $selectedShipping = $shippingMethods->first();
        $totals = $this->cartService->calculateTotals($cart, $selectedShipping, 'razorpay', $request->user());
        $addresses = $request->user() ? $request->user()->addresses()->get() : collect();
        $defaultAddress = $addresses->firstWhere('is_default_shipping', true) ?? $addresses->first();

        $codEnabled = (bool) Setting::getValue('cod_enabled', config('shopnova.cod.enabled', true));
        $codFee = (float) Setting::getValue('cod_fee', config('shopnova.cod.fee', 49));
        $codMax = (float) Setting::getValue('cod_max_order', config('shopnova.cod.max_order', 25000));

        return view('storefront.checkout', compact(
            'cart',
            'shippingMethods',
            'totals',
            'addresses',
            'defaultAddress',
            'codEnabled',
            'codFee',
            'codMax'
        ));
    }

    public function calculateTotals(Request $request): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $shippingMethod = ShippingMethod::active()->find($request->input('shipping_method_id'));
        $paymentMethod = $request->input('payment_method', 'razorpay') === 'cod' ? 'cod' : 'razorpay';
        $pinCode = $request->input('pin_code');

        $serviceable = $shippingMethod ? $shippingMethod->isServiceableForPin($pinCode) : true;
        $totals = $this->cartService->calculateTotals($cart, $shippingMethod, $paymentMethod, $request->user());

        return response()->json([
            'totals' => $totals,
            'serviceable' => $serviceable,
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'country' => ['nullable', 'string', 'max:100'],
            'shipping_method_id' => ['nullable', 'exists:shipping_methods,id'],
            'payment_method' => ['required', 'in:razorpay,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        if ($request->user() && $request->boolean('save_address')) {
            Address::create([
                'user_id' => $request->user()->id,
                'label' => 'Saved Address',
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address_line_1' => $validated['address_line_1'],
                'address_line_2' => $validated['address_line_2'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pin_code' => $validated['pin_code'],
                'country' => $validated['country'] ?? 'India',
            ]);
        }

        $cart = $this->cartService->getOrCreateCart($request->user());
        $order = $this->orderService->placeOrder($cart, $validated, $request->user());

        session(['last_order_number' => $order->order_number]);

        if ($order->payment_method === 'cod') {
            if ($request->expectsJson()) {
                return response()->json([
                    'payment_method' => 'cod',
                    'order_number' => $order->order_number,
                    'redirect_url' => route('checkout.success', ['order' => $order->order_number]),
                ]);
            }

            return redirect()->route('checkout.success', ['order' => $order->order_number])
                ->with('success', 'Order placed successfully with Cash on Delivery!');
        }

        $gatewayData = $this->razorpayService->createGatewayOrder($order);

        if ($request->expectsJson()) {
            return response()->json([
                'payment_method' => 'razorpay',
                'order_number' => $order->order_number,
                'razorpay' => [
                    'key' => $gatewayData['key'],
                    'amount' => $gatewayData['amount_paise'],
                    'currency' => $gatewayData['currency'],
                    'order_id' => $gatewayData['gateway_order_id'],
                    'name' => 'SHOPNOVA',
                    'description' => "Order #{$order->order_number}",
                    'prefill' => [
                        'name' => $order->shipping_name,
                        'email' => $order->shipping_email,
                        'contact' => $order->shipping_phone,
                    ],
                    'is_demo_mode' => $gatewayData['is_demo_mode'],
                    'demo_signature' => $gatewayData['is_demo_mode']
                        ? hash_hmac('sha256', $gatewayData['gateway_order_id'].'|pay_demo_'.$order->id, (string) config('services.razorpay.secret'))
                        : null,
                    'demo_payment_id' => $gatewayData['is_demo_mode'] ? 'pay_demo_'.$order->id : null,
                ],
                'verify_url' => route('checkout.razorpay.verify'),
                'success_url' => route('checkout.success', ['order' => $order->order_number]),
            ]);
        }

        return view('storefront.razorpay-pay', [
            'order' => $order,
            'gatewayData' => $gatewayData,
        ]);
    }

    public function verifyRazorpay(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'order_number' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        $order = Order::where('order_number', $data['order_number'])->firstOrFail();

        $paymentRecord = Payment::where('order_id', $order->id)
            ->where('gateway_order_id', $data['razorpay_order_id'])
            ->first();

        if (!$paymentRecord) {
            return response()->json(['message' => 'Gateway order mismatch.'], 422);
        }

        if (!$this->razorpayService->verifySignature(
            $data['razorpay_order_id'],
            $data['razorpay_payment_id'],
            $data['razorpay_signature']
        )) {
            $this->razorpayService->markPaymentFailed($order, $data['razorpay_order_id'], $data['razorpay_payment_id'], $data);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Invalid Razorpay payment signature.'], 422);
            }

            return redirect()->route('checkout.index')->with('error', 'Payment signature verification failed.');
        }

        $this->razorpayService->processCapturedPayment(
            $order,
            $data['razorpay_order_id'],
            $data['razorpay_payment_id'],
            $data['razorpay_signature'],
            null,
            $data
        );

        session(['last_order_number' => $order->order_number]);

        if ($request->expectsJson()) {
            return response()->json([
                'verified' => true,
                'redirect_url' => route('checkout.success', ['order' => $order->order_number]),
            ]);
        }

        return redirect()->route('checkout.success', ['order' => $order->order_number])
            ->with('success', 'Payment verified and order confirmed!');
    }

    public function razorpayWebhook(Request $request): Response
    {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (!$this->razorpayService->verifyWebhookSignature($rawBody, $signature)) {
            return response('Invalid signature', 401);
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            return response('Invalid payload', 400);
        }

        $event = $payload['event'] ?? '';
        $eventId = $request->header('X-Razorpay-Event-Id') ?: ($payload['event_id'] ?? hash('sha256', $rawBody));
        $paymentEntity = $payload['payload']['payment']['entity'] ?? null;

        if (!$paymentEntity || empty($paymentEntity['order_id'])) {
            return response('Ignored', 200);
        }

        $gatewayOrderId = $paymentEntity['order_id'];
        $gatewayPaymentId = $paymentEntity['id'] ?? ('pay_wh_'.Str::random(8));

        $payment = Payment::where('gateway_order_id', $gatewayOrderId)->first();
        if (!$payment || !$payment->order) {
            return response('Order not found', 200);
        }

        if ($event === 'payment.captured' || $event === 'order.paid') {
            $this->razorpayService->processCapturedPayment(
                $payment->order,
                $gatewayOrderId,
                $gatewayPaymentId,
                null,
                $eventId,
                $payload
            );
        } elseif ($event === 'payment.failed') {
            $this->razorpayService->markPaymentFailed(
                $payment->order,
                $gatewayOrderId,
                $gatewayPaymentId,
                $payload
            );
        }

        return response('OK', 200);
    }

    public function success(Request $request): View
    {
        $orderNumber = $request->query('order', session('last_order_number'));
        $order = Order::with(['items', 'payments', 'shippingMethod'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->user_id && auth()->check() && (int) $order->user_id !== (int) auth()->id() && !auth()->user()->isAdminPanelUser()) {
            abort(403);
        }

        return view('storefront.checkout-success', compact('order'));
    }

    public function trackOrder(Request $request, string $orderNumber): View
    {
        $order = Order::with(['items', 'statusHistories', 'shipment'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->user_id && auth()->check() && (int) $order->user_id !== (int) auth()->id() && !auth()->user()->isAdminPanelUser()) {
            abort(403);
        }

        return view('storefront.order-track', compact('order'));
    }
}
