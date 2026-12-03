@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page-title', 'Tambah Data Siswa')
@section('page-subtitle', 'Menyimpan data siswa (dan opsional akun user) dalam satu DB Transaction')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('students.store') }}" class="space-y-4">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nis" class="block text-sm font-medium text-slate-700">NIS</label>
                    <input id="nis" name="nis" type="text" value="{{ old('nis') }}" required
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                @php($defaultRayon = $rayons->first())
                <input type="hidden" name="rayon_id" value="{{ old('rayon_id', $defaultRayon?->id) }}">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Rayon</label>
                    <input type="text" value="{{ $defaultRayon?->nama_rayon ?? 'Cicurug 8' }}" disabled
                           class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-600">
                </div>
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="kelas" class="block text-sm font-medium text-slate-700">Kelas</label>
                    <select id="kelas" name="kelas" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach (['10', '11', '12'] as $kelas)
                            <option value="{{ $kelas }}" @selected(old('kelas') === $kelas)>{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="rombel" class="block text-sm font-medium text-slate-700">Rombel</label>
                    <input id="rombel" name="rombel" type="text" value="{{ old('rombel') }}" required placeholder="PPLG / TJKT / DKV"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="nomor_hp" class="block text-sm font-medium text-slate-700">No. HP</label>
                    <input id="nomor_hp" name="nomor_hp" type="text" value="{{ old('nomor_hp') }}"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal') }}"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                    <input type="checkbox" name="create_account" value="1" @checked(old('create_account')) class="rounded border-slate-300 text-sky-600">
                    <span>Sekaligus buat akun login siswa (2-tabel transaction: users + students)</span>
                </label>

                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <div>
                        <label for="username" class="block text-xs font-medium text-slate-600">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-600">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-600">Password</label>
                        <input id="password" name="password" type="password"
                               class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Simpan Siswa</button>
                <a href="{{ route('students.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
