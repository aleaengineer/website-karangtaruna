@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Profil Organisasi</h1>
        <p class="text-gray-400 text-lg">Mengenal lebih dekat Karang Taruna Desa Sukaresik</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-8 text-center">Sejarah</h2>
        <p class="text-gray-300 text-lg leading-relaxed text-center max-w-3xl mx-auto">
            Karang Taruna Desa Sukaresik didirikan sebagai wadah organisasi kepemudaan yang bertujuan untuk mengembangkan potensi generasi muda di Desa Sukaresik, Kecamatan Sidareja, Kabupaten Cilacap.
        </p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8 bg-dark-card">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2 text-center">Visi &amp; Misi</h2>
        <p class="text-gray-400 text-sm md:text-base mb-8 text-center">Semangat dan tujuan organisasi</p>
        <div class="grid md:grid-cols-2 gap-8 mt-8">
            <div class="bg-dark border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-8">
                <h3 class="text-2xl font-display font-bold text-accent mb-4">Visi</h3>
                <p class="text-gray-300 leading-relaxed">Mewujudkan generasi muda Desa Sukaresik yang berkarakter, mandiri, dan berdaya saing dalam bingkai gotong royong.</p>
            </div>
            <div class="bg-dark border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-8">
                <h3 class="text-2xl font-display font-bold text-accent mb-4">Misi</h3>
                <ul class="space-y-3 text-gray-300">
                    <li class="flex items-start gap-2">&#8226; Mengembangkan potensi pemuda melalui kegiatan positif</li>
                    <li class="flex items-start gap-2">&#8226; Meningkatkan partisipasi pemuda dalam pembangunan desa</li>
                    <li class="flex items-start gap-2">&#8226; Membangun jaringan kerjasama dengan berbagai pihak</li>
                    <li class="flex items-start gap-2">&#8226; Menciptakan program pemberdayaan masyarakat</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<style>
.org-tree { display: flex; flex-direction: column; align-items: center; width: 100%; overflow-x: auto; padding: 20px 0; }
.org-row { display: flex; justify-content: center; width: 100%; }
.org-card { background: #1A1A1A; border-radius: 8px; border: 1px solid #2a2a2a; padding: 12px 16px; text-align: center; min-width: 160px; transition: transform 0.2s; z-index: 2; margin: 0 6px; }
.org-card:hover { transform: translateY(-3px); border-color: rgba(255,183,3,0.3); }
.org-card h3 { font-size: 13px; font-weight: 700; margin-bottom: 4px; }
.org-card p { font-size: 12px; color: #9ca3af; font-weight: 500; }
.org-card .pos-label { font-size: 10px; color: #6b7280; letter-spacing: 0.5px; }
.org-card .org-avatar { width: 64px; height: 64px; border-radius: 5%; object-fit: cover; margin: 0 auto 8px; display: block; }
.org-card.ketua { border-top: 4px solid #e74c3c; background: #e74c3c; }
.org-card.ketua .pos-label, .org-card.ketua p { color: #fff; }
.org-card.wakil { border-top: 4px solid #e67e22; background: #e67e22; }
.org-card.wakil .pos-label, .org-card.wakil p { color: #fff; }
.org-card.staf { border-top: 4px solid #2ecc71; background: #2ecc71; }
.org-card.staf .pos-label, .org-card.staf p { color: #fff; }
.org-card.seksi { border-top: 4px solid #8b5cf6; background: #8b5cf6; }
.org-card.seksi .pos-label, .org-card.seksi p { color: #fff; }
.org-card.seksi .pos-label { font-size: 9px; }
.org-card.anggota { border-top: 4px solid #3b82f6; background: #3b82f6; }
.org-card.anggota .pos-label, .org-card.anggota p { color: #fff; }
.org-card.anggota .pos-label { font-size: 9px; }
.line-v { width: 2px; height: 28px; background: rgba(255,255,255,0.15); position: relative; z-index: 1; }
.grid-row { display: flex; justify-content: space-between; width: 100%; max-width: 900px; position: relative; padding: 20px 0 10px; }
.grid-row::before { content: ''; position: absolute; top: 0; left: 12.5%; width: 75%; height: 2px; background: rgba(255,255,255,0.15); z-index: 1; }
.grid-item { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.grid-item::before { content: ''; position: absolute; top: -20px; width: 2px; height: 20px; background: rgba(255,255,255,0.15); z-index: 1; }
.seksi-grid-row { display: flex; justify-content: space-between; width: 100%; max-width: 900px; position: relative; padding: 0 0 10px; }
.seksi-grid-row::before { content: ''; position: absolute; top: 0; left: 12.5%; width: 75%; height: 2px; background: rgba(255,255,255,0.15); z-index: 1; }
.seksi-grid-item { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.seksi-grid-item::before { content: ''; position: absolute; top: -28px; width: 2px; height: 28px; background: rgba(255,255,255,0.15); z-index: 1; }
.seksi-content { display: flex; flex-direction: column; align-items: center; gap: 8px; }
@media (max-width: 768px) {
    .org-card { min-width: 120px; padding: 8px 12px; }
    .org-card h3 { font-size: 11px; }
    .org-card p { font-size: 10px; }
    .grid-row, .seksi-grid-row { flex-wrap: wrap; justify-content: center; gap: 10px; }
    .grid-row::before, .seksi-grid-row::before, .grid-item::before, .seksi-grid-item::before { display: none; }
    .line-v { height: 15px; }
}
</style>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="mx-auto" style="max-width: 1000px;">
        <h2 class="text-3xl md:text-4xl font-display font-bold text-accent mb-2 text-center">Struktur Organisasi</h2>
        <p class="text-gray-400 text-sm md:text-base mb-4 text-center">Kepengurusan Karang Taruna Desa Sukaresik</p>

        <div class="org-tree">

            {{-- KETUA --}}
            <div class="org-row">
                <div class="org-card ketua">
                    @php $p = $ketua; $url = $p?->photo ? asset('storage/'.$p->photo) : 'https://ui-avatars.com/api/?name='.urlencode($p?->name ?? 'K').'&background=ffffff&color=e74c3c&size=64'; @endphp
                    <img src="{{ $url }}" class="org-avatar" alt="Foto">
                    <div class="pos-label">KETUA</div>
                    <p>{{ $p->name ?? '-' }}</p>
                </div>
            </div>

            <div class="line-v"></div>

            {{-- WAKIL KETUA --}}
            <div class="org-row">
                <div class="org-card wakil">
                    @php $p = $wakil; $url = $p?->photo ? asset('storage/'.$p->photo) : 'https://ui-avatars.com/api/?name='.urlencode($p?->name ?? 'W').'&background=ffffff&color=e67e22&size=64'; @endphp
                    <img src="{{ $url }}" class="org-avatar" alt="Foto">
                    <div class="pos-label">WAKIL KETUA</div>
                    <p>{{ $p->name ?? '-' }}</p>
                </div>
            </div>

            <div class="line-v"></div>

            {{-- SEKRETARIS & BENDAHARA --}}
            <div class="grid-row">
                @php $sekList = [$sekretaris->first(), $sekretaris->skip(1)->first()]; @endphp
                @foreach($sekList as $idx => $p)
                <div class="grid-item">
                    <div class="org-card staf">
                        @php $url = $p?->photo ? asset('storage/'.$p->photo) : 'https://ui-avatars.com/api/?name='.urlencode($p?->name ?? 'S').'&background=ffffff&color=2ecc71&size=64'; @endphp
                        <img src="{{ $url }}" class="org-avatar" alt="Foto">
                        <div class="pos-label">SEKRETARIS {{ $idx + 1 }}</div>
                        <p>{{ $p->name ?? '-' }}</p>
                    </div>
                </div>
                @endforeach
                @php $benList = [$bendahara->first(), $bendahara->skip(1)->first()]; @endphp
                @foreach($benList as $idx => $p)
                <div class="grid-item">
                    <div class="org-card staf">
                        @php $url = $p?->photo ? asset('storage/'.$p->photo) : 'https://ui-avatars.com/api/?name='.urlencode($p?->name ?? 'B').'&background=ffffff&color=2ecc71&size=64'; @endphp
                        <img src="{{ $url }}" class="org-avatar" alt="Foto">
                        <div class="pos-label">BENDAHARA {{ $idx + 1 }}</div>
                        <p>{{ $p->name ?? '-' }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="line-v" style="margin-top:-18px;height:40px;"></div>

            {{-- SEKSI PER BIDANG --}}
            @php $seksiOrder = ['olahraga_seni_budaya', 'pendidikan_kerohanian', 'ekonomi_wirausaha', 'humas_kemitraan']; @endphp
            <div class="seksi-grid-row">
                @foreach($seksiOrder as $key)
                @php $items = $anggotaByBidang[$key] ?? collect(); @endphp
                <div class="seksi-grid-item">
                    <div class="seksi-content">
                        @php $ketuaSeksi = $items->first(); $ketuaUrl = $ketuaSeksi?->photo ? asset('storage/'.$ketuaSeksi->photo) : 'https://ui-avatars.com/api/?name='.urlencode($ketuaSeksi?->name ?? ':(').'&background=ffffff&color=8b5cf6&size=64'; @endphp
                        <div class="org-card seksi">
                            <img src="{{ $ketuaUrl }}" class="org-avatar" alt="Foto">
                            <div class="pos-label">{{ $bidangLabels[$key] }}</div>
                            <p>{{ $ketuaSeksi->name ?? '-' }}</p>
                            @if($ketuaSeksi?->position)
                            <div style="font-size:9px;color:rgba(255,255,255,0.75);margin-top:2px;">{{ $ketuaSeksi->position }}</div>
                            @endif
                        </div>
                        @if($items->count() > 1)
                        <div class="line-v" style="height:12px;"></div>
                        <div class="org-card anggota" style="min-width:130px;">
                            <div class="pos-label">ANGGOTA</div>
                            @foreach($items->skip(1) as $a)
                            @php $aUrl = $a->photo ? asset('storage/'.$a->photo) : 'https://ui-avatars.com/api/?name='.urlencode($a->name).'&background=ffffff&color=3b82f6&size=80'; @endphp
                            <div style="display:flex;align-items:center;gap:8px;margin-top:6px;">
                                <img src="{{ $aUrl }}" style="width:36px;height:36px;border-radius:5%;object-fit:cover;flex-shrink:0;">
                                <div style="text-align:left;">
                                    <div style="font-size:12px;color:#fff;font-weight:500;">{{ $a->name }}</div>
                                    <div style="font-size:9px;color:rgba(255,255,255,0.6);">{{ $a->position }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        @if($items->isEmpty())
                        <div class="line-v" style="height:12px;"></div>
                        <div class="org-card anggota" style="min-width:130px;opacity:0.5;">
                            <div class="pos-label">ANGGOTA</div>
                            <p style="font-size:11px;color:#6b7280;">-</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</section>
@endsection
