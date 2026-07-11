@php $isEdit = isset($anggota); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.anggota.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Anggota' : 'Tambah Anggota' }}</span>
    </x-slot>
    <div class="max-w-lg">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.anggota.update', $anggota) : route('admin.anggota.store') }}" enctype="multipart/form-data">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $anggota->name ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Jabatan</label>
                        <input type="text" name="position" value="{{ old('position', $anggota->position ?? '') }}" placeholder="Ketua, Sekretaris, dll" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Foto (opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20">
                        @if($isEdit && $anggota->photo)
                            <img src="{{ asset('storage/' . $anggota->photo) }}" class="mt-3 h-20 w-20 rounded-full object-cover">
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Bio</label>
                        <textarea name="bio" rows="3" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">{{ old('bio', $anggota->bio ?? '') }}</textarea>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" value="1" id="active" {{ old('is_active', $anggota->is_active ?? true) ? 'checked' : '' }} class="rounded bg-dark border-gray-700 text-accent focus:ring-accent">
                        <label for="active" class="text-sm text-gray-400">Aktif</label>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan</button>
                        <a href="{{ route('admin.anggota.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
