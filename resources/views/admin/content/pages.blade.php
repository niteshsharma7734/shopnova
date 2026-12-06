@extends('layouts.admin')

@section('page_title', 'CMS Pages')

@section('content')
<div class="space-y-4">
    @foreach($pages as $page)
        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="nova-card p-6 space-y-3">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-base">{{ $page->title }} <span class="text-xs text-slate-400">(/{{ $page->slug }})</span></h2>
                <label class="text-xs font-bold flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($page->is_active)> Active</label>
            </div>
            <input type="text" name="title" value="{{ $page->title }}" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <textarea name="content" rows="4" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">{{ $page->content }}</textarea>
            <button type="submit" class="nova-btn-dark text-xs">Save Page</button>
        </form>
    @endforeach
</div>
@endsection
