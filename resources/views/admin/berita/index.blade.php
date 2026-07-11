<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Berita</span>
            <a href="{{ route('admin.berita.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Berita</a>
        </div>
    </x-slot>
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="pb-3 text-gray-400 font-medium">Judul</th>
                        <th class="pb-3 text-gray-400 font-medium">Kategori</th>
                        <th class="pb-3 text-gray-400 font-medium">Status</th>
                        <th class="pb-3 text-gray-400 font-medium">Tanggal</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Berita::latest()->get() as $item)
                    <tr class="border-b border-gray-800/50 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4">
                            <p class="text-white font-medium">{{ $item->title }}</p>
                            <p class="text-gray-500 text-xs mt-0.5">{{ Str::limit($item->content, 60) }}</p>
                        </td>
                        <td class="py-3 pr-4"><span class="text-xs px-2 py-1 rounded-full bg-accent/10 text-accent">{{ $item->category }}</span></td>
                        <td class="py-3 pr-4">
                            @if($item->is_published)
                                <span class="text-xs text-green-400">Published</span>
                            @else
                                <span class="text-xs text-gray-500">Draft</span>
                            @endif
                        </td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="py-3 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.berita.edit', $item) }}" class="text-accent hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-500">Belum ada berita. <a href="{{ route('admin.berita.create') }}" class="text-accent hover:underline">Tambah sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
