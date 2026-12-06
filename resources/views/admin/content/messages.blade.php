@extends('layouts.admin')

@section('page_title', 'Contact Messages')

@section('content')
<div class="nova-card p-6 space-y-4">
    @forelse($messages as $m)
        <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
            <div class="flex justify-between text-sm">
                <strong>{{ $m->subject }} — {{ $m->name }} ({{ $m->email }})</strong>
                <span class="text-xs font-bold uppercase">{{ $m->status }}</span>
            </div>
            <p class="text-sm text-slate-600">{{ $m->message }}</p>
            <form action="{{ route('admin.messages.update', $m) }}" method="POST" class="flex flex-wrap gap-2 pt-2">
                @csrf @method('PATCH')
                <select name="status" class="rounded-lg bg-[#F5F6FA] border border-slate-200 px-3 py-1.5 text-xs">
                    <option value="new" @selected($m->status === 'new')>New</option>
                    <option value="in_progress" @selected($m->status === 'in_progress')>In Progress</option>
                    <option value="resolved" @selected($m->status === 'resolved')>Resolved</option>
                </select>
                <input type="text" name="admin_reply" value="{{ $m->admin_reply }}" placeholder="Admin reply / resolution note..." class="flex-1 rounded-lg bg-[#F5F6FA] border border-slate-200 px-3 py-1.5 text-xs">
                <button type="submit" class="nova-btn-dark text-xs py-1.5 px-4">Update</button>
            </form>
        </div>
    @empty
        <p class="text-sm text-slate-500">No contact inquiries yet.</p>
    @endforelse
</div>
@endsection
