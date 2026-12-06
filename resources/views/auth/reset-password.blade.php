@extends('layouts.storefront')

@section('title', 'Set New Password — SHOPNOVA')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="nova-card p-8">
        <h1 class="text-2xl font-extrabold text-[#202334] mb-6">Choose a New Password</h1>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Email Address</label>
                <input type="email" name="email" required value="{{ old('email', $email) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">New Password</label>
                <input type="password" name="password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="nova-btn-primary w-full py-3">Reset Password</button>
        </form>
    </div>
</div>
@endsection
