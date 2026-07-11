@extends('layouts.app')

@section('title', $berita->title)

@push('styles')
<style>
    .detail-content h2 { @apply text-2xl font-display font-bold text-white mt-8 mb-4; }
    .detail-content h3 { @apply text-xl font-display font-bold text-white mt-6 mb-3; }
    .detail-content p { @apply text-gray-300 leading-relaxed mb-4; }
    .detail-content ul, .detail-content ol { @apply text-gray-300 leading-relaxed mb-4 pl-6; }
    .detail-content li { @apply mb-2; }
    .detail-content img { @apply rounded-xl my-6 w-full; }
</style>
@endpush

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-4xl mx-auto relative z-10">
        <a href="{{ route('berita') }}" class="text-accent hover:underline mb-4 inline-block">&larr; Kembali ke Berita</a>
        <h1 class="text-3xl md:text-4xl font-display font-bold text-white mb-4">{{ $berita->title }}</h1>
        <div class="flex items-center gap-4 text-sm text-gray-500">
            <span>{{ $berita->published_at?->format('d M Y') ?: $berita->created_at->format('d M Y') }}</span>
            <span>&#8226;</span>
            <span class="text-accent">{{ $berita->category }}</span>
        </div>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        @if($berita->image)
        <div class="rounded-xl overflow-hidden mb-8 border border-gray-800">
            <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="w-full h-auto">
        </div>
        @endif

        <div class="detail-content">
            {!! nl2br(e($berita->content)) !!}
        </div>

        <div class="mt-10 pt-8 border-t border-gray-800">
            <a href="{{ route('berita') }}" class="text-accent hover:underline">&larr; Kembali ke Berita</a>
        </div>
    </div>
</section>
@endsection
