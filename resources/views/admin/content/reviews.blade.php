@extends('layouts.admin')

@section('page_title', 'Reviews Moderation')

@section('content')
<div class="nova-card p-6 space-y-4">
    @foreach($reviews as $rev)
        <div class="p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                <div>
                    <strong>{{ $rev->product?->name }}</strong> by {{ $rev->user?->name }} — <span class="text-[#FFBF47] font-bold">★ {{ $rev->rating }}/5</span>
                </div>
                <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded-full bg-slate-100">{{ $rev->status }}</span>
            </div>
            <p class="text-sm text-slate-600">{{ $rev->comment }}</p>
            <form action="{{ route('admin.reviews.update', $rev) }}" method="POST" class="flex flex-wrap gap-2">
                @csrf @method('PATCH')
                <select name="status" class="rounded-lg bg-[#F5F6FA] border border-slate-200 px-3 py-1.5 text-xs">
                    <option value="approved" @selected($rev->status === 'approved')>Approved</option>
                    <option value="pending" @selected($rev->status === 'pending')>Pending</option>
                    <option value="rejected" @selected($rev->status === 'rejected')>Rejected</option>
                </select>
                <input type="text" name="admin_reply" value="{{ $rev->admin_reply }}" placeholder="Optional reply..." class="flex-1 rounded-lg bg-[#F5F6FA] border border-slate-200 px-3 py-1.5 text-xs">
                <button type="submit" class="nova-btn-dark text-xs py-1.5 px-4">Save</button>
            </form>
        </div>
    @endforeach
</div>
<div>{{ $reviews->links() }}</div>
@endsection
