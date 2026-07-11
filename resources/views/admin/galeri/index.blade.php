<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Galeri</span>
            <a href="{{ route('admin.galeri.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Foto</a>
        </div>
    </x-slot>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse(\App\Models\Galeri::orderBy('sort_order')->get() as $item)
        <div class="admin-card p-3 group relative">
            <img src="{{ asset('storage/' . $item->image) }}" class="w-full aspect-square object-cover rounded-lg mb-2">
            <p class="text-xs text-gray-400 truncate">{{ $item->caption ?? 'Tanpa caption' }}</p>
            <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.galeri.edit', $item) }}" class="w-7 h-7 rounded-full bg-dark/80 flex items-center justify-center text-accent hover:bg-dark">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </a>
                <form method="POST" action="{{ route('admin.galeri.destroy', $item) }}" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="w-7 h-7 rounded-full bg-dark/80 flex items-center justify-center text-red-400 hover:bg-dark">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">Belum ada foto. <a href="{{ route('admin.galeri.create') }}" class="text-accent hover:underline">Tambah sekarang</a></div>
        @endforelse
    </div>
</x-admin-layout>
