@php
    $__s = \App\Models\Setting::all()->keyBy('key');
    $__alamat = $__s['address']->value ?? 'Desa Sukaresik, Kec. Sidareja, Kab. Cilacap';
    $__telepon = $__s['phone']->value ?? '08xxxxxxxxxx';
    $__email = $__s['email']->value ?? 'karangtaruna@sukaresik.desa.id';
    $__nama = $__s['site_name']->value ?? 'KT SUKARESIK';
    $__desc = $__s['description']->value ?? 'Organisasi kepemudaan yang bergerak di bidang sosial, keagamaan, dan pembangunan desa.';
@endphp
<footer class="bg-dark border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4"><img src="/images/logo-karang-taruna.png" alt="Logo" class="h-12 w-auto"><h3 class="text-2xl font-display font-bold text-accent">{{ $__nama }}</h3></div>
                <p class="text-gray-400 text-sm leading-relaxed">{{ $__desc }}</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 text-lg">Menu Cepat</h4>
                <ul class="space-y-2">
                    <li><a href="/profil" class="text-gray-400 hover:text-accent text-sm transition-colors">Profil Organisasi</a></li>
                    <li><a href="/berita" class="text-gray-400 hover:text-accent text-sm transition-colors">Berita &amp; Kegiatan</a></li>
                    <li><a href="/galeri" class="text-gray-400 hover:text-accent text-sm transition-colors">Galeri Foto</a></li>
                    <li><a href="/agenda" class="text-gray-400 hover:text-accent text-sm transition-colors">Agenda</a></li>
                    <li><a href="/keuangan" class="text-gray-400 hover:text-accent text-sm transition-colors">Laporan Keuangan</a></li>
                    <li><a href="/anggota" class="text-gray-400 hover:text-accent text-sm transition-colors">Daftar Anggota</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 text-lg">Kontak</h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex items-start gap-2"><svg class="w-5 h-5 text-accent mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span>{{ $__alamat }}</span></li>
                    <li class="flex items-center gap-2"><svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>{{ $__telepon }}</span></li>
                    <li class="flex items-center gap-2"><svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><span>{{ $__email }}</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} Karang Taruna Desa Sukaresik.</p>
            <div class="flex gap-4">
                <a href="#" class="text-gray-500 hover:text-accent transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                <a href="#" class="text-gray-500 hover:text-accent transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
            </div>
        </div>
    </div>
</footer>