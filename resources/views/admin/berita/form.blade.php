@php $isEdit = isset($berita); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.berita.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Berita' : 'Tambah Berita' }}</span>
    </x-slot>
    <div class="max-w-3xl">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.berita.update', $berita) : route('admin.berita.store') }}" enctype="multipart/form-data">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Judul Berita</label>
                        <input type="text" name="title" value="{{ old('title', $berita->title ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Kategori</label>
                        <select name="category" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                            <option value="Kegiatan" {{ old('category', $berita->category ?? '') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="Pengumuman" {{ old('category', $berita->category ?? '') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="Artikel" {{ old('category', $berita->category ?? '') == 'Artikel' ? 'selected' : '' }}>Artikel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Konten</label>
                        <textarea name="content" rows="10" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>{{ old('content', $berita->content ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Gambar (opsional)</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20">
                        @if($isEdit && $berita->image)
                            <img src="{{ asset('storage/' . $berita->image) }}" class="mt-3 h-32 rounded-lg">
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_published" value="1" id="published" {{ old('is_published', $berita->is_published ?? false) ? 'checked' : '' }} class="rounded bg-dark border-gray-700 text-accent focus:ring-accent">
                        <label for="published" class="text-sm text-gray-400">Publikasikan</label>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">{{ $isEdit ? 'Simpan' : 'Simpan' }}</button>
                        <a href="{{ route('admin.berita.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
