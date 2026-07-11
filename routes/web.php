<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $berita = \App\Models\Berita::where('is_published', true)->latest('published_at')->take(3)->get();
    $agenda = \App\Models\Agenda::where('event_date', '>=', now())->orderBy('event_date')->take(3)->get();
    $galeri = \App\Models\Galeri::latest()->take(4)->get();
    $anggotaCount = \App\Models\Anggota::where('is_active', true)->count();
    $beritaCount = \App\Models\Berita::where('is_published', true)->count();
    $agendaCount = \App\Models\Agenda::where('event_date', '>=', now())->count();
    $bidangCount = \App\Models\Anggota::whereNotNull('bidang')->distinct('bidang')->count('bidang');
    $ketua = \App\Models\Anggota::where('is_active', true)->get()->first(fn($a) => str_contains(strtolower($a->position), 'ketua') && !str_contains(strtolower($a->position), 'wakil'));
    $danaCount = rand(50000000, 150000000);
    return view('welcome', compact('berita', 'agenda', 'galeri', 'anggotaCount', 'beritaCount', 'agendaCount', 'bidangCount', 'ketua', 'danaCount'));
})->name('home');

Route::get('/profil', function () {
    $pengurus = \App\Models\Anggota::where('is_active', true)->orderBy('name')->get();

    $ketua = $pengurus->first(fn($a) => !$a->bidang && str_contains(strtolower($a->position), 'ketua'));
    $wakil = $pengurus->first(fn($a) => !$a->bidang && str_contains(strtolower($a->position), 'wakil'));
    $sekretaris = $pengurus->filter(fn($a) => !$a->bidang && str_contains(strtolower($a->position), 'sekretaris'));
    $bendahara = $pengurus->filter(fn($a) => !$a->bidang && str_contains(strtolower($a->position), 'bendahara'));

    $bidangLabels = [
        'olahraga_seni_budaya' => 'Olahraga & Seni Budaya',
        'pendidikan_kerohanian' => 'Pendidikan & Kerohanian',
        'ekonomi_wirausaha' => 'Ekonomi & Wirausaha',
        'humas_kemitraan' => 'Humas & Kemitraan',
    ];
    $anggotaByBidang = [];
    foreach (array_keys($bidangLabels) as $b) {
        $anggotaByBidang[$b] = $pengurus->filter(fn($a) => $a->bidang === $b);
    }

    return view('pages.profil', compact('ketua', 'wakil', 'sekretaris', 'bendahara', 'bidangLabels', 'anggotaByBidang'));
})->name('profil');
Route::get('/berita', function () {
    $beritaList = \App\Models\Berita::where('is_published', true)->latest('published_at')->paginate(9);
    return view('pages.berita', compact('beritaList'));
})->name('berita');
Route::get('/berita/{slug}', function ($slug) {
    $berita = \App\Models\Berita::where('slug', $slug)->where('is_published', true)->firstOrFail();
    return view('pages.detail-berita', compact('berita'));
})->name('berita.detail');
Route::get('/galeri', function () {
    $galeriList = \App\Models\Galeri::orderBy('sort_order')->get();
    return view('pages.galeri', compact('galeriList'));
})->name('galeri');
Route::get('/agenda', function () {
    $agendaList = \App\Models\Agenda::latest('event_date')->get();
    return view('pages.agenda', compact('agendaList'));
})->name('agenda');
Route::get('/anggota', function () {
    $anggotaList = \App\Models\Anggota::where('is_active', true)->orderBy('sort_order')->get();
    return view('pages.anggota', compact('anggotaList'));
})->name('anggota');
Route::view('/keuangan', 'pages.keuangan')->name('keuangan');
Route::get('/kontak', function () {
    $settings = Setting::pluck('value', 'key')->toArray();
    return view('pages.kontak', compact('settings'));
})->name('kontak');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard.index');
    })->name('dashboard');

    Route::resource('berita', BeritaController::class)->parameters(['berita' => 'berita']);
    Route::resource('agenda', AgendaController::class)->parameters(['agenda' => 'agenda']);
    Route::resource('galeri', GaleriController::class)->parameters(['galeri' => 'galeri']);
    Route::resource('keuangan', KeuanganController::class)->parameters(['keuangan' => 'keuangan']);
    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::resource('users', UserController::class)->parameters(['users' => 'user']);
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
