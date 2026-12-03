@extends('layouts.app')

@section('title', 'Tambah Dokumentasi')
@section('page-title', 'Tambah Dokumentasi')
@section('page-subtitle', 'Unggah foto kegiatan rayon')

@section('content')
    <div class="max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('dokumentasis.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="judul" class="block text-sm font-medium text-slate-700">Judul Foto</label>
                <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="foto" class="block text-sm font-medium text-slate-700">Foto</label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal Kegiatan</label>
                <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">
                    Unggah Dokumentasi
                </button>
                <a href="{{ route('dokumentasis.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
