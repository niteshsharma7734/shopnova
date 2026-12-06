@extends('layouts.admin')

@section('page_title', 'Admin Profile')

@section('content')
<div class="max-w-xl">
    <form action="{{ route('admin.profile.update') }}" method="POST" class="nova-card p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="font-extrabold text-lg">Update Staff Profile</h2>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Name</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">New Password (leave blank to keep current)</label>
            <input type="password" name="password" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <button type="submit" class="nova-btn-primary">Save Profile</button>
    </form>
</div>
@endsection
