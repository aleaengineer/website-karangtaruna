<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Anggota</span>
            <a href="{{ route('admin.anggota.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Anggota</a>
        </div>
    </x-slot>
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="pb-3 text-gray-400 font-medium">Nama</th>
                        <th class="pb-3 text-gray-400 font-medium">Jabatan</th>
                        <th class="pb-3 text-gray-400 font-medium">Status</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Anggota::orderBy('sort_order')->get() as $item)
                    <tr class="border-b border-gray-800/50 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4"><p class="text-white font-medium">{{ $item->name }}</p></td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->position }}</td>
                        <td class="py-3 pr-4">
                            @if($item->is_active)
                                <span class="text-xs text-green-400">Aktif</span>
                            @else
                                <span class="text-xs text-gray-500">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.anggota.edit', $item) }}" class="text-accent hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.anggota.destroy', $item) }}" onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-12 text-center text-gray-500">Belum ada anggota. <a href="{{ route('admin.anggota.create') }}" class="text-accent hover:underline">Tambah sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
