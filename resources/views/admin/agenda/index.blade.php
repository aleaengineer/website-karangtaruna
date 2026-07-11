<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Agenda</span>
            <a href="{{ route('admin.agenda.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Agenda</a>
        </div>
    </x-slot>
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="pb-3 text-gray-400 font-medium">Kegiatan</th>
                        <th class="pb-3 text-gray-400 font-medium">Tanggal</th>
                        <th class="pb-3 text-gray-400 font-medium">Waktu</th>
                        <th class="pb-3 text-gray-400 font-medium">Lokasi</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Agenda::latest('event_date')->get() as $item)
                    <tr class="border-b border-gray-800/50 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4"><p class="text-white font-medium">{{ $item->title }}</p></td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->event_date->format('d M Y') }}</td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->time ?? '-' }}</td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->location ?? '-' }}</td>
                        <td class="py-3 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.agenda.edit', $item) }}" class="text-accent hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.agenda.destroy', $item) }}" onsubmit="return confirm('Hapus agenda ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-500">Belum ada agenda. <a href="{{ route('admin.agenda.create') }}" class="text-accent hover:underline">Tambah sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
