@extends('layouts.app')

@section('title', 'Master Rayon')
@section('page-title', 'Data Master Rayon')
@section('page-subtitle', 'CRUD data master rayon (entitas induk tanpa relasi foreign key)')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('rayons.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama rayon..."
                       class="w-64 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('rayons.index') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>

            <a href="{{ route('rayons.create') }}"
               class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                + Tambah Rayon
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="id" label="ID" :currentSort="$sort" :currentDirection="$direction" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="nama_rayon" label="Nama Rayon" :currentSort="$sort" :currentDirection="$direction" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="students_count" label="Jumlah Siswa" :currentSort="$sort" :currentDirection="$direction" /></th>
                            <th class="px-5 py-3.5 font-semibold">Jumlah PS</th>
                            <th class="px-5 py-3.5 font-semibold text-right"><x-sort-link column="saldo_kas" label="Saldo Kas (Trigger)" :currentSort="$sort" :currentDirection="$direction" /></th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rayons as $rayon)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 text-slate-500">#{{ $rayon->id }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $rayon->nama_rayon }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $rayon->students_count }} siswa</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $rayon->ps_count }} PS</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-emerald-700">Rp {{ number_format($rayon->saldo_kas, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('rayons.show', $rayon) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Detail</a>
                                        <a href="{{ route('rayons.edit', $rayon) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                        <form method="POST" action="{{ route('rayons.destroy', $rayon) }}" onsubmit="return confirm('Hapus rayon ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Data rayon tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($rayons->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $rayons->links() }}</div>
            @endif
        </div>
    </div>
@endsection
