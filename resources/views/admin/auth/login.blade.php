<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agency Admin Login</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-slate-900">MoroccoTours <span class="text-amber-600">CMS</span></h1>
            <p class="text-sm text-slate-500 mt-1">Sign in to manage tours, menus, translations &amp; SEO</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Username or Email</label>
                <input type="text" name="login" value="{{ old('login', 'admin') }}" required autofocus class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm" placeholder="admin or admin@moroccotours.com">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm" placeholder="••••••••">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded text-amber-600">
                <span>Remember me</span>
            </label>
            <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-700 active:scale-[0.99] text-white font-bold text-sm cursor-pointer transition-all">
                Sign In to Dashboard
            </button>
        </form>
        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-400">
            Default Login: <span class="font-semibold text-slate-600">admin</span> / <span class="font-semibold text-slate-600">admin</span> (or admin@moroccotours.com)
        </div>
    </div>
</body>
</html>
