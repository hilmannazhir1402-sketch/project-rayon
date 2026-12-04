@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola data akun dan informasi pribadi Anda')

@section('content')
    @php
        $student = $user->student;
        $ps = $user->ps;
        $displayName = $student?->nama ?? $ps?->nama ?? $user->username;
        $words = preg_split('/\s+/', trim($displayName)) ?: [$user->username];
        $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
        $rayonName = $student?->rayon?->nama_rayon ?? $ps?->rayon?->nama_rayon ?? '-';
        $nomorHp = $student?->nomor_hp ?? $ps?->nomor_hp;
    @endphp

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Ringkasan profil --}}
        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-sky-500 text-2xl font-bold text-white shadow-md">
                    {{ $initials !== '' ? $initials : 'U' }}
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $displayName }}</h2>
                <p class="text-sm font-medium text-sky-600">{{ $user->roleLabel() }}</p>
                <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span> Akun Aktif
                </span>

                <dl class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-left text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">NIS</dt>
                        <dd class="font-semibold text-slate-800">{{ $student?->nis ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Kelas / Rombel</dt>
                        <dd class="font-semibold text-slate-800">
                            {{ $student ? $student->kelas.' / '.$student->rombel : '-' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Rayon</dt>
                        <dd class="font-semibold text-slate-800">{{ $rayonName }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Jabatan</dt>
                        <dd class="font-semibold text-slate-800">{{ $user->roleLabel() }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-slate-900">Keamanan Akun</h3>
                <p class="mt-1 text-xs text-slate-500">Ganti password secara berkala agar akun tetap aman.</p>
                <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs font-medium text-slate-600">Password Lama</label>
                        <input id="current_password" name="current_password" type="password" required
                               class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-600">Password Baru</label>
                        <input id="password" name="password" type="password" required
                               class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-slate-600">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Ganti Password
                    </button>
                </form>
            </div>
        </aside>

        {{-- Editable profile data --}}
        <section class="xl:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-900">Data Pribadi</h2>
                    <p class="mt-1 text-sm text-slate-500">Perubahan akan langsung diterapkan ke akun dan profil rayon Anda.</p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
                            <input id="username" name="username" type="text" required
                                   value="{{ old('username', $user->username) }}"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                            <input id="email" name="email" type="email" required
                                   value="{{ old('email', $user->email) }}"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nomor_hp" class="block text-sm font-medium text-slate-700">Nomor HP</label>
                            <input id="nomor_hp" name="nomor_hp" type="text"
                                   value="{{ old('nomor_hp', $nomorHp) }}"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none"
                                   placeholder="08xxxxxxxxxx">
                        </div>

                        <div>
                            <label for="rombel" class="block text-sm font-medium text-slate-700">Rombel</label>
                            <input id="rombel" name="rombel" type="text"
                                   value="{{ old('rombel', $student?->rombel) }}"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none"
                                   {{ $student ? '' : 'disabled' }}
                                   placeholder="{{ $student ? 'Contoh: PPLG' : 'Khusus akun siswa' }}">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Rayon</label>
                            <input type="text" value="{{ $rayonName }}" disabled
                                   class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">NIS</label>
                            <input type="text" value="{{ $student?->nis ?? '-' }}" disabled
                                   class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-500">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                        <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('profile.edit') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
