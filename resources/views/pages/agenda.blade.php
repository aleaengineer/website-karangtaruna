@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Agenda Kegiatan</h1>
        <p class="text-gray-400 text-lg">Jadwal kegiatan Karang Taruna Desa Sukaresik</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-3xl mx-auto">
        @if($agendaList->count())
        <div class="space-y-6">
            @foreach($agendaList as $item)
            @php
                $today = now()->startOfDay();
                $eventDate = $item->event_date->startOfDay();
                $diff = $today->diffInDays($eventDate, false);
                if ($diff == 0) $badge = 'Hari Ini';
                elseif ($diff == 1) $badge = 'Besok';
                elseif ($diff > 0) $badge = 'Mendatang';
                else $badge = 'Terlewat';
            @endphp
            <div class="bg-dark-card border border-gray-800 rounded-xl hover:border-primary/30 transition-all p-6 flex items-center gap-6">
                <div class="text-center shrink-0 w-20">
                    <div class="text-3xl font-display font-bold text-accent">{{ $item->event_date->format('d') }}</div>
                    <div class="text-sm text-gray-500 uppercase">{{ $item->event_date->locale('id')->isoFormat('MMM YYYY') }}</div>
                </div>
                <div class="w-px h-16 bg-gray-800"></div>
                <div class="flex-1">
                    <h3 class="text-lg text-white font-bold">{{ $item->title }}</h3>
                    @if($item->description)
                    <p class="text-gray-400 text-sm mt-1">{{ $item->description }}</p>
                    @endif
                    <div class="flex items-center gap-4 mt-3 text-xs text-gray-500">
                        @if($item->time)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $item->time }}
                        </span>
                        @endif
                        @if($item->location)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $item->location }}
                        </span>
                        @endif
                    </div>
                </div>
                <span class="text-xs px-3 py-1 rounded-full shrink-0 @if($badge == 'Hari Ini') bg-accent/10 text-accent border border-accent/30 @elseif($badge == 'Besok') bg-primary/10 text-primary border border-primary/30 @elseif($badge == 'Mendatang') bg-gray-800 text-gray-400 @else bg-gray-800/50 text-gray-600 @endif">{{ $badge }}</span>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-gray-500">Belum ada agenda kegiatan.</p>
        </div>
        @endif
    </div>
</section>
@endsection
