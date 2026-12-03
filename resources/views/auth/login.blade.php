@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-lg font-bold text-slate-900">Masuk ke Akun</h2>
    <p class="mt-1 text-sm text-slate-500">Gunakan username atau email yang terdaftar.</p>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <label for="login" class="block text-sm font-medium text-slate-700">Username atau Email</label>
            <input id="login" name="login" type="text" value="{{ old('login', session('registered_username')) }}" required autofocus
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                   placeholder="ketua atau ps">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                   placeholder="••••••••">
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                <span>Ingat saya</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-sky-600 hover:underline">Lupa password?</a>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600">
            Masuk
        </button>
    </form>

    <div class="mt-5 rounded-xl bg-slate-50 p-3 text-xs text-slate-500">
        <p class="font-semibold text-slate-700">Akun:</p>
        <p class="mt-1">Ketua Rayon: <code>ketua</code> · PS: <code>ps</code> (password: <code>password</code>)</p>
    </div>
@endsection
