@extends('layouts.storefront')

@section('title', ($page->seo_title ?: $page->title).' — SHOPNOVA')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="nova-card p-8 sm:p-10">
        <h1 class="text-3xl font-extrabold text-[#202334] mb-6">{{ $page->title }}</h1>
        <div class="prose max-w-none text-slate-600">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection
