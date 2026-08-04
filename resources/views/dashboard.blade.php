<x-app-layout>
    <div class="flex min-h-[calc(100vh-4rem)] bg-[#F9FAFB]">
        {{-- Sidebar --}}
        <aside class="w-64 bg-zinc-900 text-zinc-400 p-6 flex flex-col justify-between border-r border-zinc-800">
            <div class="space-y-6">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-8 h-8 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-900 font-bold text-sm">
                        SO
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white leading-none">Stock Opname</p>
                        <p class="text-[11px] text-zinc-500 mt-1">Warehouse v1.0</p>
                    </div>
                </div>

                <div class="h-px bg-zinc-800/80"></div>

                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-zinc-800 text-white text-sm font-medium transition-all shadow-sm">
                        <svg class="w-4 h-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Barang
                    </a>
                    <a href="{{ route('welcome') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Lihat Publik
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil
                    </a>
                </nav>
            </div>

            <div class="text-xs text-zinc-600 px-2">
                &copy; {{ date('Y') }} WMS System
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-8 lg:p-10 max-w-7xl">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Manajemen Barang</h1>
                    <p class="text-sm text-zinc-500 mt-1">Kelola stok inventaris gudang dan lokasi penyimpanan rak.</p>
                </div>
                <a href="{{ route('barang.create') }}"
                    class="inline-flex items-center gap-2 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition-all duration-200 active:scale-95">
                    Tambah Barang
                </a>
            </div>

            <div class="bg-white border border-zinc-200/80 rounded-xl shadow-sm overflow-hidden">
                <div class="grid grid-cols-[1.2fr_1.8fr_1fr_0.9fr_1fr_auto] gap-4 px-6 py-3.5 bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-bold tracking-wider uppercase text-zinc-400">
                    <div>Kode SKU</div>
                    <div>Nama Barang</div>
                    <div>Kategori</div>
                    <div>Stok</div>
                    <div>Lokasi Rak</div>
                    <div class="text-right">Aksi</div>
                </div>

                <div id="barang-table-body" class="divide-y divide-zinc-100">
                    @foreach ($barangs as $barang)
                    @php
                    $stok = $barang->stok;
                    if ($stok > 20) {
                    $stokBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200/60';
                    $dotColor = 'bg-emerald-500';
                    } elseif ($stok >= 5) {
                    $stokBadge = 'bg-amber-50 text-amber-700 border-amber-200/60';
                    $dotColor = 'bg-amber-500';
                    } else {
                    $stokBadge = 'bg-red-50 text-red-700 border-red-200/60';
                    $dotColor = 'bg-red-500';
                    }
                    @endphp

                    <div class="barang-row grid grid-cols-[1.2fr_1.8fr_1fr_0.9fr_1fr_auto] gap-4 px-6 py-4 items-center hover:bg-zinc-50/60 transition-colors"
                        data-id="{{ $barang->id }}">
                        <div>
                            <span class="font-mono text-xs font-semibold text-zinc-500 bg-zinc-100 border border-zinc-200 px-2 py-0.5 rounded">
                                {{ $barang->kode_barang }}
                            </span>
                        </div>

                        <div class="text-sm font-semibold text-zinc-900">
                            {{ $barang->nama_barang }}
                        </div>

                        <div>
                            <span class="inline-block text-xs font-medium text-zinc-600 bg-zinc-100/80 px-2.5 py-1 rounded-md border border-zinc-200/50">
                                {{ $barang->kategori }}
                            </span>
                        </div>

                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $stokBadge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                {{ $stok }} unit
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 text-xs font-medium text-zinc-600">
                            <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $barang->lokasi_rak }}
                        </div>

                        <div class="flex items-center gap-3 justify-end">
                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn-edit text-xs font-medium text-zinc-600 hover:text-zinc-900 bg-zinc-100 hover:bg-zinc-200/70 px-2.5 py-1 rounded transition-colors">
                                Edit
                            </a>
                            <button class="btn-delete text-xs text-red-500 hover:text-red-700" data-id="{{ $barang->id }}">Hapus</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>

    {{-- Modal Component --}}
    <div id="modal-overlay" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div id="modal-box" class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl border border-zinc-100 opacity-0 scale-95 transition-all">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-zinc-100">
                <h3 id="modal-title" class="text-base font-bold text-zinc-900">Tambah Barang</h3>
                <button type="button" id="btn-modal-close-icon" class="text-zinc-400 hover:text-zinc-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="barang-form" class="space-y-4">
                <input type="hidden" id="barang-id">

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Kode Barang / SKU</label>
                    <input type="text" id="input-kode" placeholder="misal: LAP-001" required
                        class="w-full rounded-lg border-zinc-300 text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition-all font-mono">
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Barang</label>
                    <input type="text" id="input-nama" placeholder="misal: MacBook Pro M2" required
                        class="w-full rounded-lg border-zinc-300 text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition-all">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Stok Unit</label>
                        <input type="number" id="input-stok" placeholder="0" required
                            class="w-full rounded-lg border-zinc-300 text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Kategori</label>
                        <input type="text" id="input-kategori" placeholder="misal: Elektronik" required
                            class="w-full rounded-lg border-zinc-300 text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Lokasi Rak</label>
                    <input type="text" id="input-lokasi" placeholder="misal: Rak A-12" required
                        class="w-full rounded-lg border-zinc-300 text-sm focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition-all">
                </div>

                <p id="form-error" class="text-xs text-red-600 bg-red-50 p-2.5 rounded-lg border border-red-200 hidden"></p>

                <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" id="btn-cancel" class="px-4 py-2 text-sm font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium bg-zinc-900 hover:bg-zinc-800 text-white rounded-lg shadow-sm transition-all active:scale-95">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>