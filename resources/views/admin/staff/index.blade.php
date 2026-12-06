@extends('layouts.admin')

@section('page_title', 'Staff & Role Permissions')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.staff.store') }}" method="POST" class="lg:col-span-4 nova-card p-6 space-y-3 h-fit">
        @csrf
        <h2 class="font-extrabold">Add Staff Member</h2>
        <input type="text" name="name" required placeholder="Full Name" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="email" name="email" required placeholder="Staff Email" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="password" name="password" required placeholder="Password (min 8 chars)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <select name="role_id" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="nova-btn-primary w-full">Create Staff Account</button>
    </form>

    <div class="lg:col-span-8 space-y-6">
        <div class="nova-card p-6">
            <h2 class="font-extrabold mb-3">Active Staff Accounts</h2>
            @foreach($staff as $member)
                <div class="py-2.5 border-b border-slate-100 flex justify-between text-sm">
                    <span><strong>{{ $member->name }}</strong> ({{ $member->email }})</span>
                    <span class="text-xs font-bold text-[#6C4CF1]">{{ $member->roles->pluck('name')->join(', ') }}</span>
                </div>
            @endforeach
        </div>

        @foreach($roles as $role)
            <form action="{{ route('admin.roles.permissions', $role) }}" method="POST" class="nova-card p-6 space-y-3">
                @csrf @method('PUT')
                <div class="flex items-center justify-between">
                    <h3 class="font-extrabold">{{ $role->name }} Permissions</h3>
                    <button type="submit" class="nova-btn-dark text-xs py-1.5 px-3">Save Permissions</button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                    @foreach($permissions as $group => $perms)
                        @foreach($perms as $perm)
                            <label class="flex items-center gap-1.5">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked($role->permissions->contains('id', $perm->id))>
                                <span>{{ $perm->name }}</span>
                            </label>
                        @endforeach
                    @endforeach
                </div>
            </form>
        @endforeach
    </div>
</div>
@endsection
