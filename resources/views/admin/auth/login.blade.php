<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign In — SHOPNOVA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#202334] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 rounded-2xl bg-[#6C4CF1] text-white font-black text-xl flex items-center justify-center mx-auto mb-3">S</div>
            <h1 class="text-2xl font-extrabold text-[#202334]">SHOPNOVA Admin</h1>
            <p class="text-xs text-slate-500 mt-1">Authorized staff sign-in</p>
        </div>

        @if(session('error'))
            <div class="p-3 rounded-xl bg-[#FF6B6B]/15 text-[#9c2424] text-xs font-semibold">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3 rounded-xl bg-[#FF6B6B]/15 text-[#9c2424] text-xs font-semibold">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Staff Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500 block mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="nova-btn-primary w-full py-3">Sign In to Admin</button>
        </form>
    </div>
</body>
</html>
