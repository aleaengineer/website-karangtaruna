@extends('layouts.app')

@section('title', 'Anggota')

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Daftar Anggota</h1>
        <p class="text-gray-400 text-lg">Pengurus Karang Taruna Desa Sukaresik</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        @if($anggotaList->count())
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($anggotaList as $item)
            @php $url = $item->photo ? asset('storage/'.$item->photo) : 'https://ui-avatars.com/api/?name='.urlencode($item->name).'&background=FFB703&color=fff&size=128'; @endphp
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-6 text-center group">
                <div class="w-24 h-24 mx-auto rounded-[5%] mb-4 overflow-hidden">
                    <img src="{{ $url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                </div>
                <h3 class="text-white font-semibold text-lg">{{ $item->name }}</h3>
                <p class="text-accent text-sm font-medium">{{ $item->position }}</p>
                @if($item->bio)
                <p class="text-gray-400 text-xs mt-2 leading-relaxed">{{ $item->bio }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-gray-500">Belum ada data anggota.</p>
        </div>
        @endif
    </div>
</section>
@endsection
