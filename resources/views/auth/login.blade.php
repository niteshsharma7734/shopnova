@extends('layouts.storefront')

@section('title', 'Sign In — SHOPNOVA')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="nova-card p-8">
        <h1 class="text-2xl font-extrabold text-[#202334] mb-1">Welcome Back</h1>
        <p class="text-sm text-slate-500 mb-6">Sign in to manage orders, addresses, and your wishlist.</p>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Email Address</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 font-semibold">
                    <input type="checkbox" name="remember" class="rounded text-[#6C4CF1]"> Remember me
                </label>
                <a href="{{ route('password.request') }}" class="font-bold text-[#6C4CF1] hover:underline">Forgot password?</a>
            </div>
            <button type="submit" class="nova-btn-primary w-full py-3">Sign In</button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            New to SHOPNOVA? <a href="{{ route('register') }}" class="font-bold text-[#6C4CF1] hover:underline">Create an account</a>
        </div>
    </div>
</div>
@endsection
