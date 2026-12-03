@extends('layouts.app')

@section('title', 'Catat Transaksi Kas')
@section('page-title', 'Catat Transaksi Kas Rayon')
@section('page-subtitle', 'Diproses atomik dengan DB::transaction() dan SQL Trigger')

@section('content')
    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('kas-rayons.store') }}" class="space-y-4">
            @csrf

            @php($defaultRayon = $rayons->first())
            <input type="hidden" name="rayon_id" value="{{ old('rayon_id', $defaultRayon?->id) }}">
            <div>
                <label class="block text-sm font-medium text-slate-700">Rayon</label>
                <input type="text" value="{{ $defaultRayon?->nama_rayon ?? 'Cicurug 8' }}" disabled
                       class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-600">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->toDateString()) }}" required
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="jenis" class="block text-sm font-medium text-slate-700">Jenis Transaksi</label>
                    <select id="jenis" name="jenis" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="pemasukan" @selected(old('jenis', 'pemasukan') === 'pemasukan')>Pemasukan</option>
                        <option value="pengeluaran" @selected(old('jenis') === 'pengeluaran')>Pengeluaran</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="nominal" class="block text-sm font-medium text-slate-700">Nominal (Rp)</label>
                <input id="nominal" name="nominal" type="number" min="100" step="100" value="{{ old('nominal') }}" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"
                       placeholder="Contoh: 50000">
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3" required
                          class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Simpan Transaksi</button>
                <a href="{{ route('kas-rayons.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
