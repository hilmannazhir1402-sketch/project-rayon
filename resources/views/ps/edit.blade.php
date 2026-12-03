@extends('layouts.app')

@section('title', 'Edit PS')
@section('page-title', 'Edit Data PS: ' . $ps->nama)

@section('content')
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('ps.update', $ps) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="rayon_id" class="block text-sm font-medium text-slate-700">Rayon</label>
                <select id="rayon_id" name="rayon_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($rayons as $rayon)
                        <option value="{{ $rayon->id }}" @selected(old('rayon_id', $ps->rayon_id) == $rayon->id)>{{ $rayon->nama_rayon }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $ps->nama) }}" required
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="nomor_hp" class="block text-sm font-medium text-slate-700">No. HP</label>
                    <input id="nomor_hp" name="nomor_hp" type="text" value="{{ old('nomor_hp', $ps->nomor_hp) }}"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            @if ($ps->user)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-800">Akun Login Terhubung</p>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        <div>
                            <label for="username" class="block text-xs font-medium text-slate-600">Username</label>
                            <input id="username" name="username" type="text" value="{{ old('username', $ps->user->username) }}"
                                   class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-medium text-slate-600">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $ps->user->email) }}"
                                   class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label for="password" class="block text-xs font-medium text-slate-600">Password Baru (Opsional)</label>
                            <input id="password" name="password" type="password"
                                   class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Perbarui PS</button>
                <a href="{{ route('ps.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
