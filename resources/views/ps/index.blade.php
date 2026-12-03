@extends('layouts.app')

@section('title', 'Pembimbing Siswa')
@section('page-title', 'Data Pembimbing Siswa (PS)')
@section('page-subtitle', 'Kelola pembimbing siswa beserta akun login PS dalam DB Transaction')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('ps.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama PS..."
                       class="w-52 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('ps.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            <a href="{{ route('ps.create') }}"
               class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                + Tambah PS
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="nama" label="Nama PS" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Rayon</th>
                            <th class="px-5 py-3.5 font-semibold">No. HP</th>
                            <th class="px-5 py-3.5 font-semibold">Akun Login</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($psList as $ps)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $ps->nama }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $ps->rayon?->nama_rayon ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $ps->nomor_hp ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $ps->user ? $ps->user->username . ' (' . $ps->user->email . ')' : 'Belum ada akun' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('ps.edit', $ps) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                        <form method="POST" action="{{ route('ps.destroy', $ps) }}" onsubmit="return confirm('Hapus data PS ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Data PS tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($psList->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $psList->links() }}</div>
            @endif
        </div>
    </div>
@endsection
