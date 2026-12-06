@extends('layouts.customer')

@section('title', 'Profile & Password — SHOPNOVA')

@section('customer-content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <form action="{{ route('account.profile.update') }}" method="POST" class="nova-card p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-extrabold text-[#202334]">My Profile</h2>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Full Name</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl bg-slate-100 border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Mobile Number</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <button type="submit" class="nova-btn-primary">Save Profile</button>
    </form>

    <form action="{{ route('account.password.update') }}" method="POST" class="nova-card p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-extrabold text-[#202334]">Change Password</h2>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Current Password</label>
            <input type="password" name="current_password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">New Password</label>
            <input type="password" name="password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="text-xs font-bold text-slate-500 block mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        </div>
        <button type="submit" class="nova-btn-dark">Update Password</button>
    </form>
</div>
@endsection
