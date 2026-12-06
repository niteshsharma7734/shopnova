@extends('layouts.storefront')

@section('title', 'About Us — SHOPNOVA')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="rounded-3xl bg-[#202334] text-white p-10">
        <span class="px-3 py-1 rounded-full bg-[#27C99A] text-[#202334] text-xs font-extrabold">OUR STORY</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-3">{{ $page?->title ?? 'About SHOPNOVA' }}</h1>
        <p class="text-slate-300 mt-2">Everything You Love, All in One Place.</p>
    </div>

    <div class="nova-card p-8 prose max-w-none text-slate-600">
        {!! $page?->content ?? '<p>SHOPNOVA is India’s curated multi-category storefront.</p>' !!}
    </div>
</div>
@endsection
