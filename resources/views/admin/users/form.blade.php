@php $isEdit = isset($user); @endphp
<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-accent text-sm">&larr; Kembali</a>
        <span>{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</span>
    </x-slot>
    <div class="max-w-lg">
        <div class="admin-card">
            <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}">
                @csrf @if($isEdit) @method('PUT') @endif
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">{{ $isEdit ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password' }}</label>
                        <input type="password" name="password" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" {{ $isEdit ? '' : 'required' }}>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" {{ $isEdit ? '' : 'required' }}>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-800">
                        <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan</button>
                        <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-accent text-sm">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
