<x-admin-layout>
    <x-slot name="header">
        <span>Pengaturan</span>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 px-4 py-3 bg-green-900/30 border border-green-800/50 rounded-lg text-sm text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf @method('PUT')
            <div class="space-y-6">
                <div class="admin-card">
                    <h3 class="text-base font-display font-bold text-white mb-4">Informasi Umum</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Situs</label>
                            <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi</label>
                            <textarea name="description" rows="3" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">{{ old('description', $settings['description'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card">
                    <h3 class="text-base font-display font-bold text-white mb-4">Kontak</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Alamat</label>
                            <textarea name="address" rows="2" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" placeholder="08xxxxxxxxxx" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Peta Lokasi</label>
                            <input type="text" name="map_location" value="{{ old('map_location', $settings['map_location'] ?? '') }}" placeholder="Contoh: Desa Sukaresik, Cilacap" class="w-full border-gray-700 bg-dark text-white rounded-lg focus:border-accent focus:ring-accent">
                            <p class="text-xs text-gray-500 mt-1">Masukkan nama tempat atau alamat (contoh: <em>Desa Sukaresik, Cilacap</em>). Atau bisa juga paste URL embed Google Maps lengkap.</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="bg-accent text-dark px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-accent-600 transition-all">Simpan Pengaturan</button>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
