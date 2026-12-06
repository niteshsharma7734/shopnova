@extends('layouts.storefront')

@section('title', 'SHOPNOVA Journal — Guides & Stories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-[#202334] mb-2">SHOPNOVA Journal</h1>
    <p class="text-sm text-slate-500 mb-8">Buying guides, tech deep dives, and lifestyle inspiration.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($blogs as $blog)
            <article class="nova-card overflow-hidden flex flex-col">
                <a href="{{ route('blog.show', $blog->slug) }}" class="block aspect-video bg-[#202334]">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <span class="text-xs font-extrabold text-[#6C4CF1] mb-1">{{ $blog->category?->name ?? 'Editorial' }}</span>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="text-lg font-extrabold text-[#202334] hover:text-[#6C4CF1] mb-2">{{ $blog->title }}</a>
                    <p class="text-sm text-slate-600 mb-4 flex-1">{{ $blog->excerpt }}</p>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="text-xs font-bold text-[#6C4CF1]">Read Article →</a>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-8">{{ $blogs->links() }}</div>
</div>
@endsection
