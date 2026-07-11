@php
$stats = [
    ['label' => 'Berita', 'count' => \App\Models\Berita::count(), 'route' => 'admin.berita.index', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
    ['label' => 'Agenda', 'count' => \App\Models\Agenda::count(), 'route' => 'admin.agenda.index', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ['label' => 'Galeri', 'count' => \App\Models\Galeri::count(), 'route' => 'admin.galeri.index', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ['label' => 'Anggota', 'count' => \App\Models\Anggota::count(), 'route' => 'admin.anggota.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
];
@endphp
<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach($stats as $s)
        <a href="{{ route($s['route']) }}" class="admin-card hover:border-accent/30 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/></svg>
                </div>
                <span class="text-3xl font-display font-bold text-white group-hover:text-accent transition-colors">{{ $s['count'] }}</span>
            </div>
            <p class="text-sm text-gray-400">{{ $s['label'] }}</p>
        </a>
        @endforeach
    </div>
    <div class="admin-card">
        <h2 class="text-lg font-display font-bold text-white mb-2">Selamat Datang di Admin Panel</h2>
        <p class="text-gray-400 text-sm">Kelola konten website Karang Taruna Desa Sukaresik. Pilih menu di sidebar untuk mulai mengelola data.</p>
    </div>
</x-admin-layout>
