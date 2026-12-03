@extends('layouts.app')

@section('title', 'Tambah Rayon')
@section('page-title', 'Tambah Data Master Rayon')

@section('content')
    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('rayons.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama_rayon" class="block text-sm font-medium text-slate-700">Nama Rayon</label>
                <input id="nama_rayon" name="nama_rayon" type="text" value="{{ old('nama_rayon') }}" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none"
                       placeholder="Contoh: Cicurug 9">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Simpan</button>
                <a href="{{ route('rayons.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
