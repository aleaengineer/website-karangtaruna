<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Pengguna</span>
            <a href="{{ route('admin.users.create') }}" class="bg-accent text-dark px-4 py-2 rounded-lg text-sm font-bold hover:bg-accent-600 transition-all">+ Tambah Pengguna</a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 px-4 py-3 bg-green-900/30 border border-green-800/50 rounded-lg text-sm text-green-400">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 px-4 py-3 bg-red-900/30 border border-red-800/50 rounded-lg text-sm text-red-400">{{ session('error') }}</div>
    @endif

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-left">
                        <th class="pb-3 text-gray-400 font-medium">Nama</th>
                        <th class="pb-3 text-gray-400 font-medium">Email</th>
                        <th class="pb-3 text-gray-400 font-medium">Bergabung</th>
                        <th class="pb-3 text-gray-400 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $item)
                    <tr class="border-b border-gray-800/50 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4">
                            <p class="text-white font-medium">{{ $item->name }}</p>
                        </td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->email }}</td>
                        <td class="py-3 pr-4 text-gray-400">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="py-3 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $item) }}" class="text-accent hover:underline text-xs">Edit</a>
                            @if($item->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                            @else
                            <span class="text-xs text-gray-600">(Akun saya)</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-12 text-center text-gray-500">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="pt-4">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
