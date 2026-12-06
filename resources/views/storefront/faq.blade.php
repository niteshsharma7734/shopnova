@extends('layouts.storefront')

@section('title', 'Frequently Asked Questions — SHOPNOVA')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-[#202334] mb-2">Frequently Asked Questions</h1>
    <p class="text-sm text-slate-500 mb-8">Quick answers about orders, Indian shipping, Razorpay, Cash on Delivery, and returns.</p>

    <div class="space-y-8">
        @foreach($faqs as $category => $items)
            <div>
                <h2 class="text-lg font-extrabold text-[#6C4CF1] mb-3">{{ $category }}</h2>
                <div class="space-y-3" x-data="{ openId: null }">
                    @foreach($items as $faq)
                        <div class="nova-card overflow-hidden">
                            <button type="button" @click="openId = openId === {{ $faq->id }} ? null : {{ $faq->id }}" class="w-full px-5 py-4 text-left font-bold text-sm text-[#202334] flex items-center justify-between">
                                <span>{{ $faq->question }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </button>
                            <div x-show="openId === {{ $faq->id }}" x-cloak class="px-5 pb-4 text-sm text-slate-600 border-t border-slate-100 pt-3">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
