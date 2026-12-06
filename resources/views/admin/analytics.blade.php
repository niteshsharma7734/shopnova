@extends('layouts.admin')

@section('page_title', 'Sales & Store Analytics')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="nova-card p-6">
        <h2 class="font-extrabold mb-4">Monthly Revenue Trend</h2>
        <canvas id="analyticsRevenueChart" height="150"></canvas>
    </div>

    <div class="nova-card p-6">
        <h2 class="font-extrabold mb-4">Top Performing Categories</h2>
        <div class="space-y-3">
            @foreach($topCategories as $cat)
                <div class="flex items-center justify-between text-sm p-3 rounded-xl bg-[#F5F6FA]">
                    <span class="font-bold">{{ $cat->name }} ({{ $cat->units }} units)</span>
                    <span class="font-extrabold text-[#6C4CF1]">₹{{ number_format((float) $cat->revenue, 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="nova-card p-6">
        <h2 class="font-extrabold mb-4">Orders by Status</h2>
        <div class="space-y-2 text-sm">
            @foreach($ordersByStatus as $row)
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="font-semibold capitalize">{{ str_replace('_', ' ', $row->status) }}</span>
                    <span><strong>{{ $row->count }}</strong> orders (₹{{ number_format((float) $row->revenue, 2) }})</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="nova-card p-6">
        <h2 class="font-extrabold mb-4">Payment Method Breakdown</h2>
        <div class="space-y-2 text-sm">
            @foreach($paymentBreakdown as $row)
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="font-bold uppercase">{{ $row->payment_method }}</span>
                    <span><strong>{{ $row->count }}</strong> orders (₹{{ number_format((float) $row->revenue, 2) }})</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('analyticsRevenueChart');
    if (ctx && window.Chart) {
        new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($salesByMonth['labels']),
                datasets: [{
                    label: 'Revenue (₹)',
                    data: @json($salesByMonth['revenues']),
                    borderColor: '#6C4CF1',
                    backgroundColor: 'rgba(108, 76, 241, 0.12)',
                    fill: true,
                    tension: 0.35
                }]
            }
        });
    }
});
</script>
@endpush
