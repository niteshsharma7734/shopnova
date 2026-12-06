@extends('layouts.admin')

@section('page_title', 'Store Settings, Shipping, Tax & Audit Logs')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="lg:col-span-7 nova-card p-6 space-y-4">
        @csrf @method('PUT')
        <h2 class="font-extrabold text-base">General, Payment & SEO Settings</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Site Name</label>
                <input type="text" name="site_name" value="{{ $settings['site_name']?->value ?? 'SHOPNOVA' }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Support Email</label>
                <input type="email" name="support_email" value="{{ $settings['support_email']?->value ?? 'support@shopnova.in' }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2">
            </div>
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Announcement Bar Text</label>
            <input type="text" name="announcement_text" value="{{ $settings['announcement_text']?->value ?? '' }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">COD Fee (₹)</label>
                <input type="number" name="cod_fee" value="{{ $settings['cod_fee']?->value ?? 49 }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">COD Max Order (₹)</label>
                <input type="number" name="cod_max_order" value="{{ $settings['cod_max_order']?->value ?? 25000 }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2">
            </div>
        </div>
        <div class="flex gap-6 text-xs font-bold">
            <label class="flex items-center gap-2"><input type="checkbox" name="razorpay_enabled" value="1" @checked(($settings['razorpay_enabled']?->value ?? '1') === '1')> Razorpay Enabled</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="cod_enabled" value="1" @checked(($settings['cod_enabled']?->value ?? '1') === '1')> COD Enabled</label>
        </div>
        <button type="submit" class="nova-btn-primary">Save Settings</button>
    </form>

    <div class="lg:col-span-5 space-y-6">
        <form action="{{ route('admin.settings.shipping.store') }}" method="POST" class="nova-card p-6 space-y-3">
            @csrf
            <h3 class="font-extrabold text-sm">Add Shipping Method</h3>
            <input type="text" name="name" required placeholder="Name" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <input type="text" name="code" required placeholder="Code (e.g. metro-same-day)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <div class="grid grid-cols-3 gap-2">
                <input type="number" step="0.01" name="rate" required placeholder="Rate ₹" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <input type="number" name="estimated_min_days" value="2" required class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <input type="number" name="estimated_max_days" value="4" required class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="nova-btn-dark text-xs w-full">Add Shipping Method</button>
        </form>

        <form action="{{ route('admin.settings.tax.store') }}" method="POST" class="nova-card p-6 space-y-3">
            @csrf
            <h3 class="font-extrabold text-sm">Add GST Tax Rate</h3>
            <div class="grid grid-cols-3 gap-2">
                <input type="text" name="name" required placeholder="GST 28%" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <input type="text" name="code" required placeholder="GST28" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <input type="number" step="0.01" name="rate" required placeholder="28" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="nova-btn-dark text-xs w-full">Add Tax Rate</button>
        </form>
    </div>
</div>

<div class="nova-card p-6">
    <h2 class="font-extrabold text-base mb-3">Recent Security & Admin Audit Logs</h2>
    <div class="space-y-2 text-xs">
        @foreach($logs as $log)
            <div class="py-2 border-b border-slate-100 flex justify-between">
                <span><strong>{{ $log->action }}</strong> — {{ $log->description }} ({{ $log->user?->email ?? 'System' }})</span>
                <span class="text-slate-400">{{ $log->created_at->format('d M Y, h:i A') }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
