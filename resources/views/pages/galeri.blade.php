@extends('layouts.app')

@section('title', 'Galeri')

@push('styles')
<style>
    .lightbox-overlay { background: rgba(0, 0, 0, 0.92); backdrop-filter: blur(8px); }
</style>
@endpush

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Galeri Foto</h1>
        <p class="text-gray-400 text-lg">Dokumentasi kegiatan Karang Taruna Desa Sukaresik</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8" x-data="{ active: null }">
    <div class="max-w-7xl mx-auto">
        @if($galeriList->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galeriList as $index => $item)
            <div
                @click="active = {{ $index + 1 }}"
                class="aspect-square rounded-xl overflow-hidden hover:scale-105 transition-transform cursor-pointer border border-gray-800 @if($loop->first) md:col-span-2 md:row-span-2 @endif relative group"
            >
                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->caption ?? 'Foto galeri' }}" class="w-full h-full object-cover" loading="lazy">
                @if($item->caption)
                <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                    <p class="text-white text-sm">{{ $item->caption }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-gray-500">Belum ada foto galeri.</p>
        </div>
        @endif
    </div>

    <template x-teleport="body">
        <div
            x-show="active !== null"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @keydown.escape="active = null"
            class="fixed inset-0 z-[9999] bg-black/60 flex items-center justify-center p-4"
            style="display: none;"
        >
            <div class="relative w-full max-w-2xl" @click.outside="active = null">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-white/60 text-sm font-medium" x-text="active + ' / {{ $galeriList->count() }}'"></span>
                    <button @click="active = null" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="relative rounded-xl overflow-hidden border border-white/10 shadow-xl bg-dark-card">
                    @foreach($galeriList as $index => $item)
                    <template x-if="active === {{ $index + 1 }}">
                        <div class="max-h-[65vh] flex items-center justify-center p-2">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->caption ?? 'Foto galeri' }}" class="max-w-full max-h-[65vh] object-contain rounded-lg">
                        </div>
                    </template>
                    @endforeach

                    <button @click="active = active > 1 ? active - 1 : {{ $galeriList->count() }}" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button @click="active = active < {{ $galeriList->count() }} ? active + 1 : 1" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </template>
</section>
@endsection
