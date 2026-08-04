<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} — Stock Opname Gudang</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            @endif

        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

        <style>
            .font-inter { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
            .font-mono-code { font-family: 'JetBrains Mono', ui-monospace, monospace; }
        </style>
    </head>
    <body class="bg-[#F9FAFB] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-inter transition-colors duration-300">
        
        <header class="w-full lg:max-w-7xl max-w-[335px] text-sm mb-12 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-2 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-md text-sm font-medium transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-5 py-2 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:bg-gray-100 dark:hover:bg-white/5 rounded-md text-sm font-medium transition-all">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-2 bg-gray-900 text-white dark:bg-white dark:text-gray-900 hover:bg-gray-800 dark:hover:bg-gray-100 rounded-md text-sm font-medium shadow-sm transition-all">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="w-full max-w-7xl mx-auto px-2 sm:px-4 flex-1">

            {{-- Page heading --}}
            <div class="mb-10 text-center sm:text-left header-content opacity-0">
                <p class="text-xs font-semibold tracking-widest text-gray-500 dark:text-gray-400 uppercase mb-2">Stock Opname</p>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white tracking-tight">Daftar Barang Gudang</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    {{ $barangs->count() }} item tercatat di sistem inventaris.
                </p>
            </div>

            @if ($barangs->isEmpty())
                {{-- Empty state --}}
                <div class="rounded-xl border border-dashed border-gray-300 dark:border-[#3E3E3A] bg-white/50 dark:bg-white/5 py-16 px-6 text-center header-content opacity-0">
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Belum ada barang yang tercatat.</p>
                </div>
            @else
                <div id="barang-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach ($barangs as $barang)
                        @php
                            $stok = $barang->stok;
                            if ($stok > 20) {
                                $stokColor = 'bg-emerald-500 shadow-emerald-500/20';
                                $stokText = 'text-emerald-700 dark:text-emerald-400';
                            } elseif ($stok >= 5) {
                                $stokColor = 'bg-amber-500 shadow-amber-500/20';
                                $stokText = 'text-amber-700 dark:text-amber-400';
                            } else {
                                $stokColor = 'bg-red-500 shadow-red-500/20';
                                $stokText = 'text-red-700 dark:text-red-400';
                            }
                        @endphp

                        <div class="barang-card bg-white dark:bg-[#121212] rounded-xl p-5 shadow-sm border border-gray-200/75 dark:border-[#2A2A2A] flex flex-col gap-3 cursor-pointer opacity-0" style="will-change: transform, opacity;">
                            {{-- Category badge --}}
                            <div>
                                <span class="inline-block text-[10px] font-bold tracking-wider uppercase bg-gray-100 dark:bg-white/10 text-gray-600 dark:text-gray-300 px-2.5 py-1 rounded-md">
                                    {{ $barang->kategori }}
                                </span>
                            </div>

                            {{-- Name + code --}}
                            <div class="mt-1">
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-base leading-snug">
                                    {{ $barang->nama_barang }}
                                </h3>
                                <p class="font-mono-code text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    {{ $barang->kode_barang }}
                                </p>
                            </div>

                            <div class="h-px bg-gray-100 dark:bg-[#2A2A2A] my-1"></div>

                            {{-- Stock & Rack Info Container --}}
                            <div class="flex items-center justify-between mt-auto pt-1">
                                {{-- Stock indicator --}}
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $stokColor }} shadow-sm"></span>
                                    <span class="text-sm font-semibold {{ $stokText }}">
                                        {{ $stok }} unit
                                    </span>
                                </div>

                                {{-- Rack location --}}
                                <div class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-white/5 px-2 py-1 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <span>{{ $barang->lokasi_rak }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>

        @if (Route::has('login'))
            <div class="h-14 hidden lg:block"></div>
        @endif
    </body>
</html>