@extends('layouts.admin')

@section('header', 'Profile & Security Settings')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl">
        <!-- Profile Information -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-1">Admin Account Details</h2>
            <p class="text-xs text-slate-500 mb-5">Update your display name, login username, and contact email address.</p>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Username / Login ID</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Letters, numbers, dashes and underscores only. Used to sign in alongside your email.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm cursor-pointer transition-colors">
                    Save Account Details
                </button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-1">Change Password</h2>
            <p class="text-xs text-slate-500 mb-5">Enter your current password before setting a new administrator password.</p>

            <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm cursor-pointer transition-colors">
                    Update Password
                </button>
            </form>
        </div>
    </div>
@endsection
