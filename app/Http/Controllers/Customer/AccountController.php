<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $recentOrders = $user->orders()->with('items')->latest()->take(5)->get();
        $stats = [
            'total_orders' => $user->orders()->count(),
            'active_orders' => $user->orders()->whereNotIn('status', ['delivered', 'cancelled', 'refunded'])->count(),
            'wishlist_count' => $user->wishlist?->items()->count() ?? 0,
            'addresses_count' => $user->addresses()->count(),
        ];

        return view('customer.dashboard', compact('user', 'recentOrders', 'stats'));
    }

    public function profile(Request $request): View
    {
        return view('customer.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function addresses(Request $request): View
    {
        $addresses = $request->user()->addresses()->latest()->get();

        return view('customer.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'country' => ['nullable', 'string', 'max:100'],
            'is_default_shipping' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        if ($request->boolean('is_default_shipping')) {
            $user->addresses()->update(['is_default_shipping' => false]);
        }

        $user->addresses()->create([
            ...$data,
            'country' => $data['country'] ?? 'India',
            'is_default_shipping' => $request->boolean('is_default_shipping'),
        ]);

        return back()->with('success', 'Address saved.');
    }

    public function updateAddress(Request $request, Address $address): RedirectResponse
    {
        $this->authorize('update', $address);

        $data = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'is_default_shipping' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_default_shipping')) {
            $request->user()->addresses()->update(['is_default_shipping' => false]);
        }

        $address->update([
            ...$data,
            'is_default_shipping' => $request->boolean('is_default_shipping'),
        ]);

        return back()->with('success', 'Address updated.');
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        $this->authorize('delete', $address);
        $address->delete();

        return back()->with('success', 'Address deleted.');
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function orderShow(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['items', 'payments', 'statusHistories', 'shipment', 'returns', 'refunds']);

        return view('customer.order-show', compact('order'));
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->orderService->updateStatus(
            $order,
            'cancelled',
            $data['reason'] ?? 'Cancelled by customer.',
            $request->user()->id
        );

        return back()->with('success', "Order {$order->order_number} has been cancelled.");
    }

    public function downloadInvoice(Order $order): Response
    {
        $this->authorize('downloadInvoice', $order);
        $order->load(['items', 'payments']);

        $pdf = Pdf::loadView('invoices.order', compact('order'));

        return $pdf->download("SHOPNOVA-Invoice-{$order->order_number}.pdf");
    }

    public function reviews(Request $request): View
    {
        $reviews = $request->user()->reviews()->with('product.images')->latest()->paginate(10);

        return view('customer.reviews', compact('reviews'));
    }

    public function returns(Request $request): View
    {
        $returns = $request->user()->returns()->with('order')->latest()->paginate(10);

        return view('customer.returns', compact('returns'));
    }

    public function storeReturn(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('requestReturn', $order);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:190'],
            'details' => ['nullable', 'string', 'max:1500'],
        ]);

        OrderReturn::create([
            'return_number' => 'RET-'.date('Y').'-'.strtoupper(Str::random(5)),
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'requested',
            'refund_amount' => $order->total,
        ]);

        $this->orderService->updateStatus($order, 'return_requested', 'Return requested by customer.', $request->user()->id);

        return redirect()->route('account.returns')->with('success', 'Return request submitted.');
    }
}
