@extends('layouts.app')

@section('title', 'Kehadiran Siswa')
@section('page-title', 'Rekap Kehadiran Siswa')
@section('page-subtitle', 'Monitoring absensi harian siswa dengan filter rentang tanggal, status, dan ekspor laporan')

@section('content')
    @php
        $canManage = auth()->user()?->canManageData();
        $exportParams = request()->query();
    @endphp

    <div class="space-y-5">
        {{-- Monthly attendance recap --}}
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Rekap Kehadiran Bulanan</h2>
                    <p class="text-xs text-slate-500">Persentase kedisiplinan tiap siswa berdasarkan status Hadir.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="GET" action="{{ route('kehadirans.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="month" name="bulan" value="{{ $bulan }}"
                               class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                        <select name="recap_kelas" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                            <option value="">Semua Kelas</option>
                            @foreach (['10', '11', '12'] as $kelas)
                                <option value="{{ $kelas }}" @selected($kelas === $recapKelas)>Kelas {{ $kelas }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                    </form>

                    @if ($canManage)
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('exports.kehadirans.recap.pdf', ['bulan' => $bulan, 'recap_kelas' => $recapKelas]) }}"
                               class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                                Export PDF
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recapKehadiran as $rekap)
                    @php
                        $persentase = $rekap->persentase;
                        $labelClass = match (true) {
                            $persentase === null => 'bg-slate-100 text-slate-600',
                            $persentase >= 90 => 'bg-emerald-100 text-emerald-700',
                            $persentase >= 75 => 'bg-sky-100 text-sky-700',
                            $persentase >= 60 => 'bg-amber-100 text-amber-700',
                            default => 'bg-rose-100 text-rose-700',
                        };
                        $barClass = match (true) {
                            $persentase === null => 'bg-slate-300',
                            $persentase >= 90 => 'bg-emerald-500',
                            $persentase >= 75 => 'bg-sky-500',
                            $persentase >= 60 => 'bg-amber-500',
                            default => 'bg-rose-500',
                        };
                    @endphp
                    <div class="flex flex-wrap items-center gap-4 px-5 py-3.5">
                        <div class="min-w-44 flex-1">
                            <p class="font-semibold text-slate-900">{{ $rekap->nama }}</p>
                            <p class="text-xs text-slate-500">
                                NIS {{ $rekap->nis }} · Kelas {{ $rekap->kelas }} {{ $rekap->rombel }}
                                · {{ $rekap->rayon?->nama_rayon ?? '-' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3 text-xs text-slate-500">
                            <span class="text-emerald-700">H {{ $rekap->hadir_bulan }}</span>
                            <span class="text-amber-700">S {{ $rekap->sakit_bulan }}</span>
                            <span class="text-sky-700">I {{ $rekap->izin_bulan }}</span>
                            <span class="text-rose-700">A {{ $rekap->alpa_bulan }}</span>
                        </div>

                        <div class="flex w-56 items-center gap-3">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $persentase ?? 0 }}%"></div>
                            </div>
                            <span class="w-14 text-right text-sm font-bold text-slate-800">
                                {{ $persentase !== null ? number_format($persentase, 0, ',', '.').'%' : '-' }}
                            </span>
                        </div>

                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $labelClass }}">
                            {{ $rekap->label_disiplin }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data siswa untuk rekap bulan ini.</p>
                @endforelse
            </div>
        </section>

        <div class="grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3">
                <p class="text-xs font-medium text-emerald-700">Hadir</p>
                <p class="mt-1 text-2xl font-bold text-emerald-800">{{ $summaryCounts['hadir'] ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-3">
                <p class="text-xs font-medium text-amber-700">Sakit</p>
                <p class="mt-1 text-2xl font-bold text-amber-800">{{ $summaryCounts['sakit'] ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-sky-200 bg-sky-50/70 px-4 py-3">
                <p class="text-xs font-medium text-sky-700">Izin</p>
                <p class="mt-1 text-2xl font-bold text-sky-800">{{ $summaryCounts['izin'] ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3">
                <p class="text-xs font-medium text-rose-700">Alpa</p>
                <p class="mt-1 text-2xl font-bold text-rose-800">{{ $summaryCounts['alpa'] ?? 0 }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('kehadirans.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama / NIS siswa..."
                       class="w-48 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">

                <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Status</option>
                    @foreach (['hadir', 'sakit', 'izin', 'alpa'] as $status)
                        <option value="{{ $status }}" @selected($status === $filters['status'])>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>

                <select name="kelas" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Kelas</option>
                    @foreach (['10', '11', '12'] as $kelas)
                        <option value="{{ $kelas }}" @selected($kelas === $filters['kelas'])>Kelas {{ $kelas }}</option>
                    @endforeach
                </select>

                <input type="date" name="tanggal_dari" value="{{ $filters['tanggal_dari'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm" title="Dari tanggal">
                <input type="date" name="tanggal_sampai" value="{{ $filters['tanggal_sampai'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm" title="Sampai tanggal">

                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('kehadirans.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('exports.kehadirans.pdf', $exportParams) }}"
                       class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Export PDF
                    </a>
                    <a href="{{ route('kehadirans.create') }}"
                       class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                        + Catat Kehadiran
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="tanggal" label="Tanggal" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Nama Siswa</th>
                            <th class="px-5 py-3.5 font-semibold">Kelas / Rombel</th>
                            <th class="px-5 py-3.5 font-semibold">Rayon</th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="status" label="Status" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            @if ($canManage)
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kehadirans as $item)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 text-slate-700">{{ $item->tanggal?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $item->student?->nama ?? '-' }}
                                    <span class="block text-xs font-normal text-slate-500">{{ $item->student?->nis }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $item->student?->kelas }} / {{ $item->student?->rombel }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $item->student?->rayon?->nama_rayon ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase
                                        {{ $item->status === 'hadir' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'sakit' ? 'bg-amber-100 text-amber-700' : ($item->status === 'izin' ? 'bg-sky-100 text-sky-700' : 'bg-rose-100 text-rose-700')) }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                @if ($canManage)
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('kehadirans.edit', $item) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                            <form method="POST" action="{{ route('kehadirans.destroy', $item) }}" onsubmit="return confirm('Hapus catatan kehadiran ini?')">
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
                                <td colspan="{{ $canManage ? 6 : 5 }}" class="px-5 py-8 text-center text-slate-500">Data kehadiran tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kehadirans->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $kehadirans->links() }}</div>
            @endif
        </div>
    </div>
@endsection
