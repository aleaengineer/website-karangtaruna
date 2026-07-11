@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .hero-section { min-height: 100vh; background: linear-gradient(135deg, #0D0D0D 0%, #1A1A1A 50%, #0D0D0D 100%); position: relative; overflow: hidden; }
    .hero-section::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'><path fill='%239D0208' fill-opacity='0.1' d='M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,208C1248,224,1344,192,1392,176L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'/></svg>") no-repeat bottom; background-size: cover; pointer-events: none; }
    .floating-shapes { position: absolute; width: 100%; height: 100%; overflow: hidden; pointer-events: none; }
    .floating-shapes span { position: absolute; display: block; width: 20px; height: 20px; background: rgba(255, 183, 3, 0.05); animation: float 25s linear infinite; bottom: -150px; border-radius: 50%; }
    @keyframes float { 0% { transform: translateY(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; } }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="hero-section flex items-center justify-center">
    <div class="floating-shapes">
        <span style="left: 10%; animation-delay: 2s; animation-duration: 25s;"></span>
        <span style="left: 25%; animation-delay: 4s; animation-duration: 30s; width: 30px; height: 30px;"></span>
        <span style="left: 40%; animation-delay: 6s; animation-duration: 22s;"></span>
        <span style="left: 55%; animation-delay: 8s; animation-duration: 35s; width: 15px; height: 15px;"></span>
        <span style="left: 70%; animation-delay: 3s; animation-duration: 28s; width: 25px; height: 25px;"></span>
        <span style="left: 85%; animation-delay: 5s; animation-duration: 20s;"></span>
    </div>
    <div class="hero-content text-center px-4 max-w-4xl mx-auto translate-y-16 md:translate-y-20" style="position: relative; z-index: 1;">
        <div class="inline-block px-4 py-2 bg-accent/10 border border-accent/30 rounded-full text-accent text-sm font-medium mb-6">&#10022; Karang Taruna Desa Sukaresik</div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-display font-bold text-white leading-tight mb-6">
            Bergerak. Berkarya.<br>
            <span class="text-accent">Berprestasi.</span>
        </h1>
        <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
            Wadah pemuda Desa Sukaresik untuk berkontribusi, berinovasi, dan membangun desa menuju masa depan yang lebih baik.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/berita" class="bg-accent text-dark font-bold px-8 py-4 rounded-lg text-lg hover:bg-accent-600 transition-all duration-300 hover:shadow-lg hover:shadow-accent/50">&#10024; Lihat Kegiatan</a>
            <a href="/anggota" class="border-2 border-primary text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary transition-all duration-300">&#128101; Daftar Anggota</a>
        </div>
        <div class="mt-16 animate-bounce">
            <svg class="w-6 h-6 text-gray-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-16 md:py-24 px-4 md:px-8 bg-dark-card border-y border-gray-800">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8">
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-6 text-center">
                <div class="text-3xl md:text-4xl font-display font-bold text-accent">{{ $anggotaCount }}+</div>
                <div class="text-gray-400 text-sm mt-1">Anggota Aktif</div>
            </div>
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-6 text-center">
                <div class="text-3xl md:text-4xl font-display font-bold text-accent">{{ $beritaCount + $agendaCount }}+</div>
                <div class="text-gray-400 text-sm mt-1">Kegiatan</div>
            </div>
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-6 text-center">
                <div class="text-3xl md:text-4xl font-display font-bold text-accent">{{ $bidangCount }}</div>
                <div class="text-gray-400 text-sm mt-1">Program Unggulan</div>
            </div>
        </div>
    </div>
</section>

{{-- Sambutan --}}
<section class="py-16 md:py-24 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-8 md:gap-16">
            @php $ketuaUrl = $ketua?->photo ? asset('storage/'.$ketua->photo) : 'https://ui-avatars.com/api/?name='.urlencode($ketua?->name ?? 'KS').'&background=FFB703&color=fff&size=256'; @endphp
            <div class="w-48 h-48 md:w-64 md:h-64 rounded-full border-2 border-accent/20 p-1 shrink-0 overflow-hidden">
                <img src="{{ $ketuaUrl }}" alt="Ketua" class="w-full h-full rounded-full object-cover">
            </div>
            <div>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2">Sambutan Ketua</h2>
                <p class="text-gray-500 text-sm uppercase tracking-wider mb-4">Karang Taruna Desa Sukaresik</p>
                <blockquote class="text-gray-300 text-lg leading-relaxed italic mb-6">
                    "Pemuda hari ini adalah pemimpin masa depan. Mari kita bangun Desa Sukaresik bersama-sama dengan semangat gotong royong dan inovasi."
                </blockquote>
                <div class="border-l-4 border-accent pl-4">
                    <p class="text-white font-bold">{{ $ketua->name ?? 'Ketua' }}</p>
                    <p class="text-gray-400 text-sm">{{ $ketua->position ?? 'Ketua' }} Karang Taruna Desa Sukaresik</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Berita --}}
<section class="py-16 md:py-24 px-4 md:px-8 bg-dark-card">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2">Berita &amp; Kegiatan</h2>
            <p class="text-gray-400 text-sm md:text-base mb-8">Informasi terbaru seputar kegiatan Karang Taruna Desa Sukaresik</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($berita as $b)
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all overflow-hidden group cursor-pointer">
                <div class="h-48 bg-gradient-to-br from-primary/20 to-accent/20 flex items-center justify-center">
                    @if($b->image)
                    <img src="{{ asset('storage/' . $b->image) }}" class="w-full h-full object-cover">
                    @else
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <span>{{ $b->published_at?->format('d M Y') ?? $b->created_at->format('d M Y') }}</span>
                        <span>&#8226;</span>
                        <span class="text-accent">Kegiatan</span>
                    </div>
                    <h3 class="text-white font-bold mb-2 group-hover:text-accent transition-colors">{{ $b->title }}</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">{{ Str::limit(strip_tags($b->content), 100) }}</p>
                    <a href="/berita/{{ $b->slug }}" class="text-accent text-sm font-medium hover:underline">Baca Selengkapnya &#8594;</a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-500">Belum ada berita.</div>
            @endforelse
        </div>
        <div class="text-center mt-10">
            <a href="/berita" class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-600 transition-all duration-300 hover:shadow-lg hover:shadow-primary/50 inline-flex items-center gap-2">Lihat Semua Berita &#8594;</a>
        </div>
    </div>
</section>

{{-- Agenda --}}
<section class="py-16 md:py-24 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2">Agenda Mendatang</h2>
            <p class="text-gray-400 text-sm md:text-base mb-8">Kegiatan dan acara yang akan datang</p>
        </div>
        <div class="max-w-2xl mx-auto space-y-4">
            @forelse($agenda as $a)
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-5 flex items-center gap-4">
                <div class="text-center shrink-0">
                    <div class="text-2xl font-display font-bold text-accent">{{ \Carbon\Carbon::parse($a->event_date)->format('d') }}</div>
                    <div class="text-xs text-gray-500 uppercase">{{ \Carbon\Carbon::parse($a->event_date)->locale('id')->isoFormat('MMM') }}</div>
                </div>
                <div class="w-px h-12 bg-gray-800"></div>
                <div class="flex-1">
                    <h4 class="text-white font-semibold">{{ $a->title }}</h4>
                    <p class="text-gray-400 text-sm">{{ Str::limit($a->description, 80) }}</p>
                </div>
                @php $ev = \Carbon\Carbon::parse($a->event_date); @endphp
                <span class="text-xs px-3 py-1 rounded-full bg-accent/10 text-accent border border-accent/30">{{ $ev->isToday() ? 'Hari Ini' : ($ev->isTomorrow() ? 'Besok' : 'Mendatang') }}</span>
            </div>
            @empty
            <div class="text-center py-12 text-gray-500">Belum ada agenda mendatang.</div>
            @endforelse
        </div>
        <div class="text-center mt-10">
            <a href="/agenda" class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-600 transition-all duration-300 hover:shadow-lg hover:shadow-primary/50 inline-flex items-center gap-2">Lihat Semua Agenda &#8594;</a>
        </div>
    </div>
</section>

{{-- Galeri --}}
<section class="py-16 md:py-24 px-4 md:px-8 bg-dark-card">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2">Galeri Kegiatan</h2>
            <p class="text-gray-400 text-sm md:text-base mb-8">Dokumentasi foto kegiatan Karang Taruna</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($galeri as $g)
            <div class="aspect-square rounded-xl overflow-hidden hover:scale-105 transition-transform cursor-pointer border border-gray-800">
                @if($g->image)
                <img src="{{ asset('storage/' . $g->image) }}" class="w-full h-full object-cover" alt="{{ $g->caption }}">
                @else
                <div class="w-full h-full bg-gradient-to-br from-primary/10 to-accent/10 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                @endif
            </div>
            @empty
            <div class="col-span-4 text-center py-12 text-gray-500">Belum ada galeri.</div>
            @endforelse
        </div>
        <div class="text-center mt-10">
            <a href="/galeri" class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-600 transition-all duration-300 hover:shadow-lg hover:shadow-primary/50 inline-flex items-center gap-2">Lihat Semua Galeri &#8594;</a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 md:py-24 px-4 md:px-8 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-primary/20 to-accent/20"></div>
    <div class="max-w-3xl mx-auto text-center relative z-10">
        <h2 class="text-3xl md:text-4xl font-display font-bold text-white mb-6">Bergabunglah Bersama Kami!</h2>
        <p class="text-gray-300 text-lg mb-8">Jadilah bagian dari perubahan. Daftarkan dirimu sebagai anggota Karang Taruna Desa Sukaresik.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/anggota" class="bg-accent text-dark font-bold px-8 py-4 rounded-lg text-lg hover:bg-accent-600 transition-all duration-300 hover:shadow-lg hover:shadow-accent/50">&#128101; Daftar Anggota</a>
            <a href="/kontak" class="border-2 border-primary text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary transition-all duration-300">&#128222; Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
