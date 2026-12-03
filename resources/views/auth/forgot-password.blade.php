@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
    <div class="flex size-12 items-center justify-center rounded-2xl bg-sky-50 text-2xl">🔐</div>
    <h2 class="mt-4 text-lg font-bold text-slate-900">Lupa Password?</h2>
    <p class="mt-1 text-sm leading-relaxed text-slate-500">
        Demi keamanan data rayon, reset password dilakukan oleh Admin Rayon atau Pembimbing Siswa (PS).
    </p>

    <ol class="mt-5 space-y-3 text-sm text-slate-700">
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-500 text-xs font-bold text-white">1</span>
            Hubungi Admin Rayon / PS melalui ketua rayon atau grup koordinasi.
        </li>
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-500 text-xs font-bold text-white">2</span>
            Sampaikan username atau NIS yang terdaftar di sistem.
        </li>
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-500 text-xs font-bold text-white">3</span>
            Admin akan mengatur ulang password melalui menu Data Siswa, lalu Anda dapat masuk kembali.
        </li>
    </ol>

    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
        Jika akun Anda belum tertaut dengan data siswa, gunakan NIS yang terdaftar saat registrasi.
    </div>

    <a href="{{ route('login') }}"
       class="mt-6 flex w-full items-center justify-center rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600">
        Kembali ke Halaman Masuk
    </a>
@endsection
