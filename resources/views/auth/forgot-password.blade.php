@extends('layouts.storefront')

@section('title', 'Forgot Password — SHOPNOVA')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="nova-card p-8">
        <h1 class="text-2xl font-extrabold text-[#202334] mb-1">Reset Password</h1>
        <p class="text-sm text-slate-500 mb-6">Enter your email and we will send you a password reset link.</p>
        @if(session('status'))
            <div class="mb-4 p-3 rounded-xl bg-[#27C99A]/15 text-[#137b5b] text-sm font-semibold">{{ session('status') }}</div>
        @endif
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Email Address</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="nova-btn-primary w-full py-3">Send Reset Link</button>
        </form>
    </div>
</div>
@endsection
