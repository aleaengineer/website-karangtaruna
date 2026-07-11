@php $isEdit = isset($keuangan); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.keuangan.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Transaksi' : 'Tambah Transaksi' }}</span>
    </x-slot>
    <div class="max-w-lg">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.keuangan.update', $keuangan) : route('admin.keuangan.store') }}">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ old('transaction_date', $keuangan->transaction_date ?? now()->format('Y-m-d')) }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Keterangan</label>
                        <input type="text" name="description" value="{{ old('description', $keuangan->description ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Jumlah (Rp)</label>
                        <input type="number" name="amount" step="0.01" value="{{ old('amount', $keuangan->amount ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Jenis</label>
                        <select name="type" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                            <option value="income" {{ old('type', $keuangan->type ?? '') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="expense" {{ old('type', $keuangan->type ?? '') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan</button>
                        <a href="{{ route('admin.keuangan.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
