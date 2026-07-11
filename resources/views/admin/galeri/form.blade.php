@php $isEdit = isset($galeri); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.galeri.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Foto' : 'Tambah Foto' }}</span>
    </x-slot>
    <div class="max-w-lg">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}" enctype="multipart/form-data">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Foto</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20" {{ $isEdit ? '' : 'required' }}>
                        @if($isEdit && $galeri->image)
                            <img src="{{ asset('storage/' . $galeri->image) }}" class="mt-3 h-32 rounded-lg">
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Caption</label>
                        <input type="text" name="caption" value="{{ old('caption', $galeri->caption ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Urutan</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $galeri->sort_order ?? 0) }}" class="w-24 border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan</button>
                        <a href="{{ route('admin.galeri.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
