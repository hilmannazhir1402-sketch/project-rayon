<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Project Rayon') - SMK Wikrama Bogor</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        @php
            $authUser = auth()->user();
        @endphp
        <div class="flex min-h-screen flex-col lg:flex-row">
            {{-- Sidebar --}}
            <aside class="w-full shrink-0 border-b border-slate-200 bg-white lg:w-64 lg:border-b-0 lg:border-r">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-sky-500 text-base font-bold text-white shadow-sm">
                            R
                        </div>
                        <div>
                            <p class="font-bold tracking-tight text-slate-900">Project Rayon</p>
                            <p class="text-xs text-slate-500">SMK Wikrama Bogor</p>
                        </div>
                    </div>

                    <label for="nav-toggle"
                           class="flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 lg:hidden">
                        <span aria-hidden="true">☰</span>
                        <span>Menu</span>
                    </label>
                </div>

                <input id="nav-toggle" type="checkbox" class="peer hidden lg:hidden" />

                <nav class="hidden space-y-1 p-4 text-sm peer-checked:block lg:block" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('students.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Data Siswa</span>
                    </a>

                    <a href="{{ route('kehadirans.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('kehadirans.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Kehadiran</span>
                    </a>

                    <a href="{{ route('jadwal-pikets.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('jadwal-pikets.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Jadwal Piket</span>
                    </a>

                    <a href="{{ route('kas-rayons.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('kas-rayons.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Kas Rayon</span>
                    </a>

                    <a href="{{ route('pengumumans.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('pengumumans.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Pengumuman</span>
                    </a>

                    <a href="{{ route('dokumentasis.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('dokumentasis.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Dokumentasi</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('profile.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Profil Saya</span>
                    </a>

                    @if ($authUser && $authUser->isGuru())
                        <div class="pt-4">
                            <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Administrasi</p>
                        </div>

                        <a href="{{ route('rayons.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('rayons.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Master Rayon</span>
                        </a>

                        <a href="{{ route('ps.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('ps.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Pembimbing Siswa (PS)</span>
                        </a>

                        <a href="{{ route('audit-logs.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('audit-logs.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Log Trigger & Transaksi</span>
                        </a>
                    @endif
                </nav>
            </aside>

            {{-- Main Content --}}
            <div class="flex flex-1 flex-col">
                <header class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
                    <div>
                        <h1 class="text-lg font-bold tracking-tight text-slate-900">@yield('page-title', trim($__env->yieldContent('title', 'Dashboard')))</h1>
                        @hasSection('page-subtitle')
                            <p class="text-xs text-slate-500">@yield('page-subtitle')</p>
                        @endif
                    </div>

                    @if ($authUser)
                        <div class="flex items-center gap-3">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-1.5 py-1 transition hover:bg-slate-50">
                                <div class="flex size-9 items-center justify-center rounded-full bg-sky-500 text-xs font-bold text-white">
                                    {{ mb_strtoupper(mb_substr($authUser->student?->nama ?? $authUser->ps?->nama ?? $authUser->username, 0, 1)) }}
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-slate-800">{{ $authUser->student?->nama ?? $authUser->ps?->nama ?? $authUser->username }}</p>
                                    <p class="text-xs text-slate-500">{{ $authUser->email }}</p>
                                </div>
                            </a>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold uppercase tracking-wide
                                {{ $authUser->isGuru() ? 'bg-sky-100 text-sky-700' : ($authUser->isKetua() ? 'bg-blue-100 text-blue-700' : ($authUser->isPs() ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700')) }}">
                                {{ $authUser->roleLabel() }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endif
                </header>

                <main class="flex-1 p-6">
                    @if (session('success'))
                        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <p class="font-semibold">Terdapat kesalahan pada input:</p>
                            <ul class="mt-1 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
