<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-zinc-800 leading-tight">Edit Barang</h2>
    </x-slot>

    <div class="flex min-h-[calc(100vh-4rem)]">
        {{-- Sidebar --}}
        <aside class="w-56 bg-zinc-900 text-zinc-300 p-5 space-y-2">
            <p class="text-white font-semibold mb-4">Stock Opname</p>
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded text-sm hover:bg-zinc-800">Barang</a>
            <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded text-sm hover:bg-zinc-800">Lihat Publik</a>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded text-sm hover:bg-zinc-800">Profil</a>
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-8 bg-zinc-50">
            <div class="max-w-lg">
                <div class="flex items-center gap-2 mb-6">
                    <a href="{{ route('dashboard') }}" class="text-sm text-zinc-500 hover:text-zinc-900">Barang</a>
                    <span class="text-zinc-300">/</span>
                    <span class="text-sm text-zinc-900">Edit</span>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl p-6">
                    <form method="POST" action="{{ route('barang.update', $barang->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-medium text-zinc-600 mb-1">Kode Barang</label>
                            <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                            @error('kode_barang')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-600 mb-1">Nama Barang</label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                            @error('nama_barang')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-zinc-600 mb-1">Stok</label>
                                <input type="number" name="stok" min="0" value="{{ old('stok', $barang->stok) }}"
                                    class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                                @error('stok')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-600 mb-1">Kategori</label>
                                <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}"
                                    class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                                @error('kategori')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-600 mb-1">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $barang->lokasi_rak) }}"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                            @error('lokasi_rak')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm text-zinc-600">Batal</a>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-zinc-900 hover:bg-zinc-800 rounded-lg">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>