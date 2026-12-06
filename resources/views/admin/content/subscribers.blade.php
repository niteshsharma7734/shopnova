@extends('layouts.admin')

@section('page_title', 'Newsletter Subscribers')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.subscribers.export') }}" class="nova-btn-dark text-xs">Export CSV</a>
</div>
<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Email</th><th class="p-4">Status</th><th class="p-4">Subscribed At</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($subscribers as $s)
                <tr>
                    <td class="p-4 font-bold">{{ $s->email }}</td>
                    <td class="p-4">{{ ucfirst($s->status) }}</td>
                    <td class="p-4 text-xs text-slate-500">{{ $s->subscribed_at?->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $subscribers->links() }}</div>
@endsection
