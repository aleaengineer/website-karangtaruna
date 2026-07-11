@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
<section class="pt-32 pb-4 md:pt-40 md:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Laporan Keuangan</h1>
        <p class="text-gray-400 text-lg">Transparansi keuangan Karang Taruna Desa Sukaresik</p>
    </div>
</section>

<section class="py-6 md:py-10 px-4 md:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid md:grid-cols-3 gap-6 mb-12">
            <div class="bg-dark-card border border-gray-800 rounded-xl p-6 text-center">
                <div class="text-2xl font-display font-bold text-accent">Rp 25.000.000</div>
                <div class="text-gray-400 text-sm mt-1">Total Pemasukan</div>
            </div>
            <div class="bg-dark-card border border-gray-800 rounded-xl p-6 text-center">
                <div class="text-2xl font-display font-bold text-primary">Rp 18.500.000</div>
                <div class="text-gray-400 text-sm mt-1">Total Pengeluaran</div>
            </div>
            <div class="bg-dark-card border border-gray-800 rounded-xl p-6 text-center">
                <div class="text-2xl font-display font-bold text-white">Rp 6.500.000</div>
                <div class="text-gray-400 text-sm mt-1">Saldo Akhir</div>
            </div>
        </div>

        <div class="bg-dark-card border border-gray-800 rounded-xl overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="text-left p-4 text-accent font-semibold">Tanggal</th>
                        <th class="text-left p-4 text-accent font-semibold">Keterangan</th>
                        <th class="text-right p-4 text-accent font-semibold">Pemasukan</th>
                        <th class="text-right p-4 text-accent font-semibold">Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 1; $i <= 5; $i++)
                    <tr class="border-b border-gray-800 hover:bg-white/5 transition-colors">
                        <td class="p-4 text-gray-300">{{ now()->subDays($i)->format('d/m/Y') }}</td>
                        <td class="p-4 text-gray-300">Keterangan transaksi {{ $i }}</td>
                        <td class="p-4 text-right text-accent">{{ $i % 2 == 0 ? 'Rp ' . number_format(rand(500000, 5000000), 0, ',', '.') : '-' }}</td>
                        <td class="p-4 text-right text-primary">{{ $i % 2 != 0 ? 'Rp ' . number_format(rand(500000, 5000000), 0, ',', '.') : '-' }}</td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

