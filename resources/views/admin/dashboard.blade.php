@extends('layouts.admin')

@section('page_title', 'Executive Overview')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="nova-card p-5">
        <p class="text-xs font-bold text-slate-400">Total Paid Revenue</p>
        <p class="text-2xl font-black text-[#6C4CF1] mt-1">₹{{ number_format($metrics['total_revenue'], 2) }}</p>
    </div>
    <div class="nova-card p-5">
        <p class="text-xs font-bold text-slate-400">Total Orders</p>
        <p class="text-2xl font-black text-[#202334] mt-1">{{ $metrics['total_orders'] }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $metrics['pending_orders'] }} pending • {{ $metrics['delivered_orders'] }} delivered</p>
    </div>
    <div class="nova-card p-5">
        <p class="text-xs font-bold text-slate-400">Active Products</p>
        <p class="text-2xl font-black text-[#27C99A] mt-1">{{ $metrics['total_products'] }}</p>
        <p class="text-xs text-[#FF6B6B] font-semibold mt-1">{{ $metrics['low_stock_count'] }} low-stock alert(s)</p>
    </div>
    <div class="nova-card p-5">
        <p class="text-xs font-bold text-slate-400">Registered Customers</p>
        <p class="text-2xl font-black text-[#202334] mt-1">{{ $metrics['total_customers'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 nova-card p-6">
        <h2 class="font-extrabold text-base mb-4">Sales by Month (INR)</h2>
        <canvas id="adminMonthlySalesChart" height="120"></canvas>
    </div>
    <div class="lg:col-span-4 nova-card p-6">
        <h2 class="font-extrabold text-base mb-4">Low-Stock Alerts</h2>
        <div class="space-y-3">
            @forelse($lowStockProducts as $lp)
                <div class="flex items-center justify-between text-sm py-2 border-b border-slate-100 last:border-0">
                    <div class="min-w-0">
                        <a href="{{ route('admin.products.edit', $lp) }}" class="font-bold text-[#202334] hover:text-[#6C4CF1] truncate block">{{ $lp->name }}</a>
                        <span class="text-xs text-slate-400">{{ $lp->category?->name }}</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-[#FF6B6B]/15 text-[#9c2424] text-xs font-extrabold shrink-0">{{ $lp->stock_quantity }} left</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">All products are sufficiently stocked.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 nova-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-base">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#6C4CF1]">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-2">Order #</th>
                        <th class="py-2">Customer</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentOrders as $order)
                        <tr>
                            <td class="py-2.5 font-bold"><a href="{{ route('admin.orders.show', $order) }}" class="text-[#6C4CF1] hover:underline">{{ $order->order_number }}</a></td>
                            <td class="py-2.5">{{ $order->shipping_name }}</td>
                            <td class="py-2.5"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->status_badge_color }}">{{ $order->status_label }}</span></td>
                            <td class="py-2.5 text-right font-bold">₹{{ number_format((float) $order->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-5 nova-card p-6">
        <h2 class="font-extrabold text-base mb-4">Best-Selling Products</h2>
        <div class="space-y-3">
            @foreach($bestSellingProducts as $bp)
                <div class="flex items-center justify-between gap-3 text-sm py-2 border-b border-slate-100 last:border-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $bp->primary_image_url }}" alt="{{ $bp->name }}" class="w-10 h-10 rounded-lg object-cover bg-[#F5F6FA]">
                        <div class="min-w-0">
                            <p class="font-bold truncate">{{ $bp->name }}</p>
                            <p class="text-xs text-slate-400">{{ $bp->sales_count }} sold</p>
                        </div>
                    </div>
                    <span class="font-extrabold shrink-0">₹{{ number_format((float) $bp->effective_price, 0) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminMonthlySalesChart');
    if (ctx && window.Chart) {
        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($salesByMonth['labels']),
                datasets: [{
                    label: 'Sales Revenue (₹)',
                    data: @json($salesByMonth['revenues']),
                    backgroundColor: '#6C4CF1',
                    borderRadius: 8
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    }
});
</script>
@endpush
