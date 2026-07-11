<nav x-data="{ open: false, scrolled: false }" 
     @scroll.window="scrolled = window.scrollY > 50"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
     :class="scrolled ? 'bg-dark/95 backdrop-blur-md shadow-lg shadow-black/50' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20">
            <a href="/" class="flex items-center gap-2 group">
                <div class="flex items-center gap-3"><img src="/images/logo-karang-taruna.png" alt="Logo Karang Taruna" class="h-10 w-auto"><span class="text-xl font-display font-bold text-accent">{{ \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'KT SUKARESIK' }}</span></div>
            </a>
            <div class="hidden md:flex items-center gap-1">
                <a href="/" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Beranda</a>
                <a href="/profil" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Profil</a>
                <a href="/berita" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Berita</a>
                <a href="/galeri" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Galeri</a>
                <a href="/agenda" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Agenda</a>
                <a href="/anggota" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Anggota</a>
                <a href="/kontak" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-accent transition-colors rounded-lg hover:bg-white/5">Kontak</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden md:inline-flex bg-accent text-dark font-bold px-4 py-2 rounded-lg text-sm hover:bg-accent-600 transition-all">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden md:inline-flex bg-primary text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary-600 transition-all">Login Admin</a>
                @endauth
                <button @click="open = !open" class="md:hidden p-2 text-gray-300 hover:text-accent">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             @click.outside="open = false"
             class="md:hidden pb-4">
            <div class="flex flex-col gap-1 bg-dark-card rounded-xl p-4 border border-gray-800">
                <a href="/" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Beranda</a>
                <a href="/profil" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Profil</a>
                <a href="/berita" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Berita</a>
                <a href="/galeri" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Galeri</a>
                <a href="/agenda" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Agenda</a>
                <a href="/anggota" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Anggota</a>
                <a href="/kontak" class="px-4 py-3 text-sm font-medium text-gray-300 hover:text-accent hover:bg-white/5 rounded-lg transition-colors">Kontak</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="mt-2 bg-accent text-dark font-bold text-center py-2 rounded-lg">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="mt-2 bg-primary text-white text-center py-2 rounded-lg">Login Admin</a>
                @endauth
            </div>
        </div>
    </div>
</nav>