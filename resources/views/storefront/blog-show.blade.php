@extends('layouts.storefront')

@section('title', ($blog->seo_title ?: $blog->title).' — SHOPNOVA')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <span class="px-3 py-1 rounded-full bg-[#6C4CF1]/10 text-[#6C4CF1] text-xs font-extrabold">{{ $blog->category?->name ?? 'Journal' }}</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#202334] mt-3 mb-2">{{ $blog->title }}</h1>
    <p class="text-xs text-slate-500 mb-6">Published {{ $blog->published_at?->format('d M Y') }} • {{ $blog->views_count }} views</p>

    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full rounded-3xl mb-8 shadow-sm">

    <div class="nova-card p-6 sm:p-10 prose max-w-none text-slate-700">
        {!! $blog->content !!}
    </div>
</article>
@endsection
