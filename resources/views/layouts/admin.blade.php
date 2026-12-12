<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — {{ cms_setting('site_name', 'MoroccoTours CMS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-200 shrink-0"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="text-white font-extrabold text-base tracking-tight">
                    MoroccoTours <span class="text-amber-400">CMS</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">&times;</button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-sm">
                @php
                    $pendingBookingsCount = \App\Models\Booking::query()->where('status', 'pending')->count();
                @endphp

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Overview</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.bookings.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/></svg>
                                <span>Bookings &amp; Inquiries</span>
                            </span>
                            @if($pendingBookingsCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-slate-900 leading-none">
                                    {{ $pendingBookingsCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Tourism Catalog</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.tours.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.tours.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            <span>Tours &amp; Circuits</span>
                        </a>
                        <a href="{{ route('admin.destinations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.destinations.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>Destinations</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            <span>Categories &amp; Menu</span>
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.reviews.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <span>Verified Reviews</span>
                        </a>
                        <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.blog.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                            <span>Travel Blog</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Site &amp; CMS Builder</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.menu-items.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.menu-items.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                            <span>Header Menu</span>
                        </a>
                        <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.hero-slides.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                            <span>Hero Slider</span>
                        </a>
                        <a href="{{ route('admin.homepage-sections.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.homepage-sections.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                            <span>Homepage Builder</span>
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.pages.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span>Pages &amp; Banners</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Global &amp; Localization</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>Settings, Theme &amp; Schema</span>
                        </a>
                        <a href="{{ route('admin.social-links.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.social-links.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            <span>Social Media Links</span>
                        </a>
                        <a href="{{ route('admin.languages.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.languages.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <span>Languages</span>
                        </a>
                        <a href="{{ route('admin.ui-translations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.ui-translations.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/></svg>
                            <span>Translations / UI Labels</span>
                        </a>
                        <a href="{{ route('admin.currencies.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.currencies.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <span>Currencies</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Account</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-amber-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Profile &amp; Security</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-slate-900">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <form method="POST" action="{{ route('admin.clear-cache') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer transition-colors">Clear Cache</button>
                    </form>
                    <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline-flex px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-medium transition-colors">View Site &rarr;</a>

                    <!-- Top-Right Admin Account Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold cursor-pointer transition-colors">
                            <span class="w-6 h-6 rounded-full bg-amber-600 text-white text-xs font-bold flex items-center justify-center uppercase">
                                {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                            </span>
                            <span class="hidden sm:inline">{{ auth()->user()->username ?: auth()->user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div x-show="open" x-transition x-cloak class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Profile &amp; Security</a>
                            <a href="{{ route('admin.menu-items.index') }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Header Menu</a>
                            <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
