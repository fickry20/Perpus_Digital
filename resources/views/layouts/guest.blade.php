<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PustakaDigital') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .glass {
                background: rgba(30, 41, 59, 0.7);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }
            .glow-input:focus {
                border-color: rgb(16, 185, 129);
                box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
            }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-100 min-h-screen overflow-x-hidden flex flex-col justify-between">
        <div class="flex-1 flex">
            <!-- Left Panel: Brand Experience (Hidden on Mobile) -->
            <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 overflow-hidden flex-col justify-between p-12 border-r border-slate-800">
                <!-- Background Glowing Blobs -->
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>

                <!-- Header Logo -->
                <div class="relative z-10">
                    <a href="/" class="flex items-center gap-3 active:scale-95 transition-all">
                        <div class="h-10 w-10 bg-emerald-500 rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" class="w-6 h-6 text-slate-900" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-emerald-400 to-indigo-400 bg-clip-text text-transparent">PustakaDigital</span>
                    </a>
                </div>

                <!-- Value Proposition -->
                <div class="relative z-10 my-auto max-w-lg">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold mb-6">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Perpustakaan Era Baru
                    </span>
                    <h1 class="text-4xl xl:text-5xl font-extrabold tracking-tight text-white mb-6 leading-tight">
                        Temukan Wawasan Baru di <span class="bg-gradient-to-r from-emerald-400 to-indigo-400 bg-clip-text text-transparent">PustakaDigital</span>
                    </h1>
                    <p class="text-slate-400 leading-relaxed">
                        Nikmati kemudahan mengakses ribuan buku referensi, mengelola peminjaman mandiri secara digital, dan melacak seluruh riwayat bacaan Anda dalam satu dashboard terintegrasi.
                    </p>

                    <div class="mt-10 grid grid-cols-2 gap-6">
                        <div class="p-4 rounded-xl bg-slate-850/50 border border-slate-800">
                            <div class="text-2xl font-bold text-emerald-400">1.5k+</div>
                            <div class="text-xs text-slate-500 mt-1">Koleksi Buku</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-850/50 border border-slate-800">
                            <div class="text-2xl font-bold text-indigo-400">850+</div>
                            <div class="text-xs text-slate-500 mt-1">Pembaca Aktif</div>
                        </div>
                    </div>
                </div>

                <!-- Footer / Back Link -->
                <div class="relative z-10 text-slate-500 text-xs flex justify-between items-center">
                    <span>&copy; {{ date('Y') }} PustakaDigital.</span>
                    <a href="/" class="hover:text-emerald-400 transition-colors flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Right Panel: Auth Forms -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12 relative">
                <!-- Background Decorative Blob for mobile -->
                <div class="lg:hidden absolute top-1/4 left-1/4 w-72 h-72 bg-emerald-500/5 rounded-full blur-[80px] pointer-events-none"></div>
                <div class="absolute bottom-10 right-10 w-72 h-72 bg-indigo-500/5 rounded-full blur-[80px] pointer-events-none"></div>

                <!-- Mobile Header Logo -->
                <div class="lg:hidden mb-8">
                    <a href="/" class="flex items-center gap-2">
                        <div class="h-9 w-9 bg-emerald-500 rounded-lg flex items-center justify-center shadow-md shadow-emerald-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" class="w-5 h-5 text-slate-900" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold tracking-tight bg-gradient-to-r from-emerald-400 to-indigo-400 bg-clip-text text-transparent">PustakaDigital</span>
                    </a>
                </div>

                <!-- Form Card Wrapper -->
                <div class="w-full max-w-md glass rounded-3xl p-8 sm:p-10 shadow-2xl relative z-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

