<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected RazorpayService $razorpayService,
    ) {}

    public function index(Request $request): View
    {
        $orders = Order::with('user')
            ->when($request->filled('q'), fn ($q) => $q->where('order_number', 'like', '%'.$request->q.'%')->orWhere('shipping_name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->payment_status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items', 'payments', 'statusHistories.changedByUser', 'shipment', 'refunds', 'returns']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $statuses = implode(',', array_keys(config('shopnova.order_statuses')));
        $data = $request->validate([
            'status' => ["required", "in:{$statuses}"],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $this->orderService->updateStatus($order, $data['status'], $data['comment'] ?? null, $request->user()->id);
        ActivityLog::record('order.status_updated', "Updated {$order->order_number} to {$data['status']}", $order);

        return back()->with('success', 'Order status updated.');
    }

    public function updateShipment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'carrier' => ['required', 'string', 'max:120'],
            'tracking_number' => ['required', 'string', 'max:120'],
            'tracking_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:label_created,picked_up,in_transit,out_for_delivery,delivered'],
        ]);

        Shipment::updateOrCreate(
            ['order_id' => $order->id],
            [
                ...$data,
                'shipped_at' => $order->shipment?->shipped_at ?? now(),
                'delivered_at' => $data['status'] === 'delivered' ? now() : null,
            ]
        );

        if ($order->status === 'confirmed' || $order->status === 'processing' || $order->status === 'packed') {
            $this->orderService->updateStatus($order, 'shipped', "Shipped via {$data['carrier']} ({$data['tracking_number']})", $request->user()->id);
        }

        return back()->with('success', 'Shipment tracking updated.');
    }

    public function collectCod(Order $order): RedirectResponse
    {
        if ($order->payment_method !== 'cod') {
            return back()->with('error', 'Only COD orders can be marked collected manually.');
        }

        $order->update(['payment_status' => 'paid']);
        $order->payments()->where('payment_method', 'cod')->update(['status' => 'paid', 'paid_at' => now()]);
        ActivityLog::record('payment.cod_collected', "COD collected for {$order->order_number}", $order);

        return back()->with('success', 'COD payment marked as collected.');
    }

    public function refund(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:'.$order->total],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $this->razorpayService->issueRefund(
            $order,
            number_format((float) $data['amount'], 2, '.', ''),
            $data['reason'],
            $request->user()->id
        );

        ActivityLog::record('order.refunded', "Refunded ₹{$data['amount']} on {$order->order_number}", $order);

        return back()->with('success', 'Refund processed successfully.');
    }

    public function payments(): View
    {
        $payments = Payment::with('order')->latest()->paginate(20);

        return view('admin.orders.payments', compact('payments'));
    }

    public function returns(): View
    {
        $returns = OrderReturn::with(['order', 'user'])->latest()->paginate(20);

        return view('admin.orders.returns', compact('returns'));
    }

    public function updateReturn(Request $request, OrderReturn $orderReturn): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:requested,approved,rejected,picked_up,received,refunded'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $orderReturn->update([
            ...$data,
            'processed_by' => $request->user()->id,
        ]);

        if ($data['status'] === 'received' || $data['status'] === 'refunded') {
            $this->orderService->updateStatus($orderReturn->order, 'returned', 'Return received and verified.', $request->user()->id);
        }

        return back()->with('success', 'Return request updated.');
    }
}
