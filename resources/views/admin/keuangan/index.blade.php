<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Keuangan</span>
            <a href="{{ route('admin.keuangan.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Transaksi</a>
        </div>
    </x-slot>

    @php
        $totalIncome = \App\Models\Keuangan::where('type', 'income')->sum('amount');
        $totalExpense = \App\Models\Keuangan::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
    @endphp

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="admin-card text-center">
            <p class="text-2xl font-display font-bold text-accent">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Pemasukan</p>
        </div>
        <div class="admin-card text-center">
            <p class="text-2xl font-display font-bold text-primary">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Pengeluaran</p>
        </div>
        <div class="admin-card text-center">
            <p class="text-2xl font-display font-bold text-white">Rp {{ number_format($balance, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Saldo</p>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="pb-3 text-gray-400 font-medium">Tanggal</th>
                        <th class="pb-3 text-gray-400 font-medium">Keterangan</th>
                        <th class="pb-3 text-gray-400 font-medium">Jenis</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Jumlah</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Keuangan::latest('transaction_date')->get() as $item)
                    <tr class="border-b border-gray-800/50 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4 text-gray-400">{{ $item->transaction_date->format('d/m/Y') }}</td>
                        <td class="py-3 pr-4"><p class="text-white">{{ $item->description }}</p></td>
                        <td class="py-3 pr-4">
                            <span class="text-xs px-2 py-1 rounded-full {{ $item->type == 'income' ? 'bg-green-900/30 text-green-400' : 'bg-red-900/30 text-red-400' }}">
                                {{ $item->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 text-right {{ $item->type == 'income' ? 'text-accent' : 'text-primary' }}">
                            Rp {{ number_format($item->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.keuangan.edit', $item) }}" class="text-accent hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.keuangan.destroy', $item) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-500">Belum ada transaksi. <a href="{{ route('admin.keuangan.create') }}" class="text-accent hover:underline">Tambah sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
