<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name', 'Karang Taruna') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        .admin-sidebar { background: linear-gradient(180deg, #0D0D0D 0%, #1A1A1A 100%); }
        .admin-link { position: relative; display: flex; align-items: center; gap: 0.75rem; width: 100%; padding: 0.5rem 1rem; font-size: 0.875rem; line-height: 1.25rem; color: #9ca3af; border-radius: 0.5rem; transition: all 0.2s ease; }
        .admin-link:hover { background-color: rgba(255,255,255,0.04); color: #fff; }
        .admin-link.active { background-color: rgba(255,183,3,0.08); color: #FFB703; }
        .admin-link.active::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 2px; height: 1.25rem; background-color: #FFB703; border-top-right-radius: 2px; border-bottom-right-radius: 2px; }
        .admin-link svg { width: 1.25rem; height: 1.25rem; flex-shrink: 0; }
        .admin-link.active svg { color: #FFB703; }
        .admin-link.logout { color: #6b7280; }
        .admin-link.logout:hover { color: #d1d5db; background-color: rgba(255,255,255,0.04); }
        .admin-card { background-color: #1A1A1A; border: 1px solid #1f2937; border-radius: 0.75rem; padding: 1.5rem; }

        #admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 40;
            height: 100vh;
            width: 16rem;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        #admin-sidebar.open {
            transform: translateX(0);
        }
        #sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 30;
            display: none;
        }
        #sidebar-overlay.open {
            display: block;
        }

        @media (min-width: 1024px) {
            #admin-sidebar {
                position: sticky;
                transform: translateX(0);
            }
            #sidebar-overlay {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-dark text-[#F8F9FA] antialiased font-sans">
    <div class="min-h-screen flex lg:flex-row">
        {{-- Overlay --}}
        <div id="sidebar-overlay" onclick="toggleSidebar()"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="admin-sidebar shrink-0 border-r border-gray-800 flex flex-col">
            <div class="flex items-center h-16 px-4 border-b border-gray-800 shrink-0">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-karang-taruna.png') }}" alt="Logo" class="h-8 w-auto">
                    <span class="text-base font-display font-bold tracking-tight text-accent">KT Admin</span>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-3">
                <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.berita.index') }}" class="admin-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Berita</span>
                </a>
                <a href="{{ route('admin.agenda.index') }}" class="admin-link {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Agenda</span>
                </a>
                <a href="{{ route('admin.galeri.index') }}" class="admin-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri</span>
                </a>
                <a href="{{ route('admin.keuangan.index') }}" class="admin-link {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Keuangan</span>
                </a>
                <a href="{{ route('admin.anggota.index') }}" class="admin-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Anggota</span>
                </a>

                <div class="pt-3 pb-1">
                    <div class="px-4 text-xs font-medium uppercase tracking-wider text-gray-600">Lainnya</div>
                </div>

                <a href="{{ route('admin.settings.index') }}" class="admin-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Pengaturan</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    <span>Pengguna</span>
                </a>
            </nav>

            <div class="border-t border-gray-800/60 py-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-link logout w-full">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-h-screen min-w-0">
            <header class="bg-dark-card border-b border-gray-800 px-4 lg:px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-md text-gray-400 hover:text-white hover:bg-white/10 transition-colors" aria-label="Toggle sidebar">
                        <svg id="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    @if (isset($header))
                        <div class="text-xl font-display font-bold text-white truncate">{{ $header }}</div>
                    @endif
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-sm text-gray-400 hidden sm:block">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="text-xs font-bold text-accent">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                </div>
            </header>
            <main class="flex-1 p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            document.getElementById('admin-sidebar').classList.toggle('open');
            document.getElementById('sidebar-overlay').classList.toggle('open');
            document.body.classList.toggle('overflow-hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>