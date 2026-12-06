@extends('layouts.customer')

@section('title', 'Address Book — SHOPNOVA')

@section('customer-content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($addresses as $address)
            <div class="nova-card p-5 flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#6C4CF1]/10 text-[#6C4CF1] text-xs font-extrabold">{{ $address->label }}</span>
                        @if($address->is_default_shipping)
                            <span class="text-[11px] font-bold text-[#148765]">Default Shipping</span>
                        @endif
                    </div>
                    <p class="font-bold text-sm text-[#202334]">{{ $address->full_name }} • {{ $address->phone }}</p>
                    <p class="text-xs text-slate-600 mt-1">{{ $address->formatted }}</p>
                </div>
                <form action="{{ route('account.addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Delete this address?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-[#FF6B6B] hover:underline">Delete Address</button>
                </form>
            </div>
        @endforeach
    </div>

    <form action="{{ route('account.addresses.store') }}" method="POST" class="nova-card p-6 space-y-4">
        @csrf
        <h2 class="text-lg font-extrabold text-[#202334]">Add New Address</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <input type="text" name="label" required placeholder="Label (Home / Work)" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            <input type="text" name="full_name" required placeholder="Full Name" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            <input type="email" name="email" required placeholder="Email" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="text" name="phone" required placeholder="Mobile Number" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            <input type="text" name="pin_code" required placeholder="6-digit PIN Code" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <input type="text" name="address_line_1" required placeholder="Address Line 1" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="text" name="city" required placeholder="City" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            <input type="text" name="state" required placeholder="State" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <label class="flex items-center gap-2 text-xs font-semibold">
            <input type="checkbox" name="is_default_shipping" value="1" class="rounded text-[#6C4CF1]"> Set as default shipping address
        </label>
        <button type="submit" class="nova-btn-primary">Save Address</button>
    </form>
</div>
@endsection
