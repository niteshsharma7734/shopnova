@extends('layouts.admin')

@section('page_title', 'Return Requests')

@section('content')
<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Return #</th><th class="p-4">Order</th><th class="p-4">Reason</th><th class="p-4">Update Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($returns as $r)
                <tr>
                    <td class="p-4 font-bold">{{ $r->return_number }}</td>
                    <td class="p-4">{{ $r->order?->order_number }}</td>
                    <td class="p-4 text-xs">{{ $r->reason }}<div class="text-slate-400">{{ $r->details }}</div></td>
                    <td class="p-4">
                        <form action="{{ route('admin.returns.update', $r) }}" method="POST" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="rounded-lg bg-[#F5F6FA] border border-slate-200 px-2 py-1 text-xs">
                                @foreach(['requested', 'approved', 'rejected', 'picked_up', 'received', 'refunded'] as $st)
                                    <option value="{{ $st }}" @selected($r->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="nova-btn-dark text-xs py-1 px-3">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $returns->links() }}</div>
@endsection
