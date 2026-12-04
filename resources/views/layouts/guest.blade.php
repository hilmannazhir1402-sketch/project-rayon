<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Masuk') - Rayon Cicurug 8</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-2">
            {{-- Branding panel --}}
            <aside class="relative hidden overflow-hidden bg-gradient-to-br from-sky-500 via-sky-600 to-slate-800 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="absolute -right-24 -top-24 size-72 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-32 -left-20 size-80 rounded-full bg-sky-400/20 blur-3xl"></div>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <div class="flex size-12 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg">
                            <img src="{{ asset('images/wikrama-logo.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain p-0.5">
                        </div>
                        <div>
                            <p class="text-lg font-bold tracking-tight">Rayon Cicurug 8</p>
                            <p class="text-xs text-sky-200">SMK Wikrama Bogor</p>
                        </div>
                    </div>

                    <h1 class="mt-14 max-w-md text-4xl font-black leading-tight tracking-tight">
                        Sistem Informasi<br>Manajemen Rayon
                    </h1>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-sky-100">
                        Satu tempat untuk memantau kedisiplinan, jadwal piket, dan transparansi kas rayon
                        Cicurug 8 secara real-time.
                    </p>

                    <ul class="mt-10 space-y-3 text-sm text-sky-100">
                        <li class="flex items-center gap-3">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-white/10">✓</span>
                            Data siswa lintas kelas 10, 11, dan 12 terpusat.
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-white/10">✓</span>
                            Rekap kehadiran dan jadwal piket harian.
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-white/10">✓</span>
                            Pencatatan kas rayon yang transparan.
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-sky-200/80">
                    © {{ now()->year }} Rayon Cicurug 8 · Project Sistem Informasi Manajemen Rayon
                </p>
            </aside>

            {{-- Form panel --}}
            <main class="flex items-center justify-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-md">
                    <div class="mb-6 flex items-center gap-3 lg:hidden">
                        <div class="flex size-11 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-md">
                            <img src="{{ asset('images/wikrama-logo.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain p-0.5">
                        </div>
                        <div>
                            <p class="text-base font-bold text-slate-900">Rayon Cicurug 8</p>
                            <p class="text-xs text-slate-500">SMK Wikrama Bogor</p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        @if (session('success'))
                            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                                <ul class="list-disc pl-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @yield('content')
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400 lg:hidden">
                        © {{ now()->year }} Rayon Cicurug 8 · SMK Wikrama Bogor
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
