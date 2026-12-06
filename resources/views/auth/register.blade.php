@extends('layouts.storefront')

@section('title', 'Create Account — SHOPNOVA')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="nova-card p-8">
        <h1 class="text-2xl font-extrabold text-[#202334] mb-1">Create Account</h1>
        <p class="text-sm text-slate-500 mb-6">Join SHOPNOVA for faster checkout and order tracking.</p>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Full Name</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Email Address</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Mobile Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="9876543210" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="nova-btn-primary w-full py-3">Create Account</button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            Already have an account? <a href="{{ route('login') }}" class="font-bold text-[#6C4CF1] hover:underline">Sign In</a>
        </div>
    </div>
</div>
@endsection
