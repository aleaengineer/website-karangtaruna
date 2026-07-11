@php $isEdit = isset($agenda); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.agenda.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Agenda' : 'Tambah Agenda' }}</span>
    </x-slot>
    <div class="max-w-2xl">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Kegiatan</label>
                        <input type="text" name="title" value="{{ old('title', $agenda->title ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">{{ old('description', $agenda->description ?? '') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Tanggal</label>
                            <input type="date" name="event_date" value="{{ old('event_date', $agenda->event_date ?? now()->format('Y-m-d')) }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Waktu</label>
                            <input type="text" name="time" value="{{ old('time', $agenda->time ?? '') }}" placeholder="08:00 - Selesai" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $agenda->location ?? '') }}" placeholder="Balai Desa Sukaresik" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan</button>
                        <a href="{{ route('admin.agenda.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
