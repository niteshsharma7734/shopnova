@extends('layouts.storefront')

@section('title', 'Contact Us — SHOPNOVA')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
    <div class="md:col-span-5 space-y-4">
        <div class="nova-card p-6 bg-[#202334] text-white border-0">
            <h1 class="text-2xl font-extrabold mb-2">Get in Touch</h1>
            <p class="text-sm text-slate-300 mb-6">Questions about your order, bulk buying, or returns? Our Bengaluru team responds within 24 hours.</p>
            <div class="space-y-3 text-sm">
                <p><strong>Email:</strong> support@shopnova.in</p>
                <p><strong>Phone:</strong> +91 80 4567 8900</p>
                <p><strong>Address:</strong> 42 Innovation Park, Indiranagar, Bengaluru 560038</p>
            </div>
        </div>
    </div>

    <div class="md:col-span-7">
        <form action="{{ route('contact.submit') }}" method="POST" class="nova-card p-6 sm:p-8 space-y-4">
            @csrf
            <h2 class="text-xl font-extrabold text-[#202334]">Send Us a Message</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Full Name</label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Phone (Optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Subject</label>
                    <input type="text" name="subject" required value="{{ old('subject') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Message</label>
                <textarea name="message" rows="4" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="nova-btn-primary">Send Message</button>
        </form>
    </div>
</div>
@endsection
