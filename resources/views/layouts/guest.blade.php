<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0D0D0D">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ config('app.name', 'Karang Taruna') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .auth-gradient { background: linear-gradient(135deg, #0D0D0D 0%, #1A1A1A 50%, #0D0D0D 100%); }
        .auth-shapes span { position: absolute; display: block; width: 20px; height: 20px; background: rgba(255, 183, 3, 0.05); animation: authFloat 25s linear infinite; bottom: -150px; border-radius: 50%; }
        @keyframes authFloat { 0% { transform: translateY(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; } }
    </style>
</head>
<body class="bg-dark text-[#F8F9FA] antialiased font-sans">
    <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 relative auth-gradient overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent pointer-events-none"></div>
        <div class="auth-shapes absolute inset-0 pointer-events-none">
            <span style="left: 10%; animation-delay: 2s; animation-duration: 25s;"></span>
            <span style="left: 25%; animation-delay: 4s; animation-duration: 30s; width: 30px; height: 30px;"></span>
            <span style="left: 40%; animation-delay: 6s; animation-duration: 22s;"></span>
            <span style="left: 55%; animation-delay: 8s; animation-duration: 35s; width: 15px; height: 15px;"></span>
            <span style="left: 70%; animation-delay: 3s; animation-duration: 28s; width: 25px; height: 25px;"></span>
            <span style="left: 85%; animation-delay: 5s; animation-duration: 20s;"></span>
        </div>
        <div class="w-full max-w-sm relative z-10">
            <div class="text-center mb-6">
                <a href="/" class="inline-flex flex-col items-center gap-1.5">
                    <img src="{{ asset('images/logo-karang-taruna.png') }}" alt="Logo Karang Taruna" class="h-12 w-auto">
                    <span class="text-lg font-display font-bold text-accent tracking-wider">KT SUKARESIK</span>
                </a>
            </div>
            <div class="relative bg-gradient-to-b from-dark-card to-dark border border-gray-800 rounded-xl shadow-xl shadow-black/60 p-6 pt-8">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-12 h-1 bg-accent rounded-full"></div>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
