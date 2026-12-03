@extends('layouts.app')

@section('title', 'Kas Rayon')
@section('page-title', 'Transparansi & Pengelolaan Kas Rayon')
@section('page-subtitle', 'Dilindungi DB::transaction() + SQL Trigger untuk sinkronisasi saldo & audit log otomatis')

@section('content')
    @php
        $canManage = auth()->user()?->canManageCash();
        $canAdd = auth()->user()?->canAddCash();
        $exportParams = request()->query();
    @endphp

    <div class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-sky-500 to-sky-700 p-4 text-white shadow-sm">
                <p class="text-xs font-medium text-sky-200">Total Saldo Kas Aktif</p>
                <p class="mt-1 text-2xl font-bold">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-sky-200/80">Akumulasi seluruh rayon</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                <p class="text-xs font-medium text-emerald-700">Total Pemasukan (Filter)</p>
                <p class="mt-1 text-2xl font-bold text-emerald-800">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-4">
                <p class="text-xs font-medium text-rose-700">Total Pengeluaran (Filter)</p>
                <p class="mt-1 text-2xl font-bold text-rose-800">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-sky-200 bg-sky-50/70 p-4">
                <p class="text-xs font-medium text-sky-700">Selisih Kas (Filter)</p>
                <p class="mt-1 text-2xl font-bold text-sky-800">Rp {{ number_format($saldoFiltered, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('kas-rayons.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari keterangan..."
                       class="w-48 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">



                <select name="jenis" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Jenis</option>
                    <option value="pemasukan" @selected($filters['jenis'] === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($filters['jenis'] === 'pengeluaran')>Pengeluaran</option>
                </select>

                <input type="date" name="tanggal_dari" value="{{ $filters['tanggal_dari'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                <input type="date" name="tanggal_sampai" value="{{ $filters['tanggal_sampai'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">

                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('kas-rayons.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            @if ($canAdd)
                <div class="flex flex-wrap items-center gap-2">
                    @if ($canManage)
                        <a href="{{ route('exports.kas-rayons.pdf', $exportParams) }}"
                           class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                            Export PDF
                        </a>
                    @endif
                    <a href="{{ route('kas-rayons.create') }}"
                       class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                        + Catat Transaksi
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[740px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="tanggal" label="Tanggal" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="jenis" label="Jenis" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold text-right"><x-sort-link column="nominal" label="Nominal" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Keterangan</th>
                            @if ($canManage)
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kasRayons as $kas)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 text-slate-700">{{ $kas->tanggal?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase
                                        {{ $kas->jenis === 'pemasukan' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $kas->jenis }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold {{ $kas->jenis === 'pemasukan' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $kas->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $kas->keterangan }}</td>
                                @if ($canManage)
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('kas-rayons.edit', $kas) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                            <form method="POST" action="{{ route('kas-rayons.destroy', $kas) }}" onsubmit="return confirm('Hapus transaksi kas ini? Saldo rayon akan otomatis disesuaikan oleh SQL Trigger.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManage ? 5 : 4 }}" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi kas rayon.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kasRayons->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $kasRayons->links() }}</div>
            @endif
        </div>
    </div>
@endsection
