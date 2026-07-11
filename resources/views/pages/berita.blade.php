@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Berita &amp; Kegiatan</h1>
        <p class="text-gray-400 text-lg">Informasi terbaru seputar kegiatan Karang Taruna</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        @if($beritaList->count())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($beritaList as $item)
            <a href="{{ route('berita.detail', $item->slug) }}" class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-primary/20 to-accent/20 flex items-center justify-center overflow-hidden">
                    @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <span>{{ $item->published_at?->format('d M Y') ?: $item->created_at->format('d M Y') }}</span>
                        <span>&#8226;</span>
                        <span class="text-accent">{{ $item->category }}</span>
                    </div>
                    <h3 class="text-white font-bold mb-2 group-hover:text-accent transition-colors">{{ $item->title }}</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">{{ Str::limit(strip_tags($item->content), 120) }}</p>
                    <span class="text-accent text-sm font-medium">Baca Selengkapnya &#8594;</span>
                </div>
            </a>
            @endforeach
        </div>

        @if($beritaList->hasPages())
        <div class="flex justify-center mt-10 gap-2">
            @if($beritaList->onFirstPage())
                <span class="px-4 py-2 bg-primary text-white rounded-lg font-semibold">1</span>
            @else
                <a href="{{ $beritaList->previousPageUrl() }}" class="px-4 py-2 bg-dark-card border border-gray-800 text-gray-400 rounded-lg hover:border-accent transition-colors">&laquo;</a>
            @endif
            @for($i = 1; $i <= $beritaList->lastPage(); $i++)
                @if($i == $beritaList->currentPage())
                    <span class="px-4 py-2 bg-primary text-white rounded-lg font-semibold">{{ $i }}</span>
                @else
                    <a href="{{ $beritaList->url($i) }}" class="px-4 py-2 bg-dark-card border border-gray-800 text-gray-400 rounded-lg hover:border-accent transition-colors">{{ $i }}</a>
                @endif
            @endfor
            @if($beritaList->hasMorePages())
                <a href="{{ $beritaList->nextPageUrl() }}" class="px-4 py-2 bg-dark-card border border-gray-800 text-gray-400 rounded-lg hover:border-accent transition-colors">&raquo;</a>
            @endif
        </div>
        @endif
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <p class="text-gray-500">Belum ada berita.</p>
        </div>
        @endif
    </div>
</section>
@endsection
