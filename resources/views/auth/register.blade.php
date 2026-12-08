@extends('layouts.guest')

@section('title', 'Daftar Akun Siswa')

@section('content')
    <h2 class="text-lg font-bold text-slate-900">Registrasi Akun Siswa</h2>
    <p class="mt-1 text-sm text-slate-500">Daftar sebagai siswa untuk melihat kehadiran, piket, dan kas rayon.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
        </div>

        <div>
            <label for="nis" class="block text-sm font-medium text-slate-700">NIS</label>
            <input id="nis" name="nis" type="text" value="{{ old('nis') }}"
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                   placeholder="Contoh: 0051234502">
            <p class="mt-1 text-xs text-slate-500">Opsional. Jika NIS cocok dengan data siswa yang belum terhubung, akun akan otomatis terhubung.</p>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600">
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-5 border-t border-slate-100 pt-4 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:underline">Masuk di sini</a>
    </div>
@endsection
