@extends('layouts.app')

@section('title', 'Jadwal Piket')
@section('page-title', 'Jadwal Piket Rayon')
@section('page-subtitle', 'Pembagian tugas piket kebersihan siswa per hari dan area tanggung jawab')

@section('content')
    @php
        $canManage = auth()->user()?->canManageData();
        $canPresence = auth()->user()?->canManagePiketPresence();
        $exportParams = request()->query();
    @endphp

    <div class="space-y-5">
        {{-- Weekly duty board --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="font-semibold text-slate-900">Papan Piket Pekan Berjalan</h2>
                <p class="text-xs text-slate-500">Pembagian petugas kebersihan dari Senin sampai Jumat beserta area tanggung jawabnya.</p>
            </div>

            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-5">
                @foreach ($hariList as $hari)
                    @php $petugas = $weeklyBoard->get($hari, collect()); @endphp
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60">
                        <div class="flex items-center justify-between border-b border-slate-200 px-3 py-2">
                            <h3 class="text-sm font-bold capitalize text-slate-800">{{ $hari }}</h3>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-slate-500">{{ $petugas->count() }} petugas</span>
                        </div>
                        <ul class="space-y-2 p-3 text-xs">
                            @forelse ($petugas as $item)
                                <li class="rounded-lg bg-white p-2.5 shadow-sm">
                                    <p class="font-semibold text-slate-900">{{ $item->student?->nama ?? '-' }}</p>
                                    <p class="text-slate-500">Kelas {{ $item->student?->kelas }} {{ $item->student?->rombel }}</p>
                                    <p class="mt-1 inline-flex rounded bg-sky-50 px-1.5 py-0.5 font-medium capitalize text-sky-700">
                                        {{ $item->area_tanggung_jawab }}
                                    </p>

                                    <div class="mt-2 flex items-center justify-between gap-2 border-t border-slate-100 pt-2">
                                        @if ($item->hadir === true)
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">HADIR</span>
                                        @elseif ($item->hadir === false)
                                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">TIDAK HADIR</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">BELUM</span>
                                        @endif

                                        @if ($canPresence)
                                            <form method="POST" action="{{ route('jadwal-pikets.kehadiran', $item) }}" class="flex items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="hadir" class="rounded-lg border border-slate-300 bg-white px-1.5 py-1 text-[10px]">
                                                    <option value="1" @selected($item->hadir === true)>Hadir</option>
                                                    <option value="0" @selected($item->hadir === false)>Tidak</option>
                                                </select>
                                                <button type="submit" class="rounded-lg bg-sky-500 px-2 py-1 text-[10px] font-semibold text-white hover:bg-sky-600">Simpan</button>
                                            </form>
                                        @endif
                                    </div>
                                </li>
                            @empty
                                <li class="py-4 text-center text-slate-400">Belum ada petugas.</li>
                            @endforelse
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('jadwal-pikets.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari siswa atau area..."
                       class="w-52 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">

                <select name="hari" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Hari</option>
                    @foreach ($hariList as $hari)
                        <option value="{{ $hari }}" @selected($hari === $filters['hari'])>{{ ucfirst($hari) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('jadwal-pikets.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('exports.jadwal-pikets.pdf', $exportParams) }}"
                       class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Export PDF
                    </a>
                    <a href="{{ route('jadwal-pikets.create') }}"
                       class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                        + Tambah Jadwal
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="hari" label="Hari" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Nama Siswa</th>
                            <th class="px-5 py-3.5 font-semibold">Kelas / Rombel</th>
                            <th class="px-5 py-3.5 font-semibold">Rayon</th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="area_tanggung_jawab" label="Area Tanggung Jawab" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Status Piket</th>
                            @if ($canManage)
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($jadwalPikets as $piket)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-semibold capitalize text-sky-700">{{ $piket->hari }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $piket->student?->nama ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $piket->student?->kelas }} / {{ $piket->student?->rombel }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $piket->student?->rayon?->nama_rayon ?? '-' }}</td>
                                <td class="px-5 py-3.5 capitalize text-slate-700">{{ $piket->area_tanggung_jawab }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($piket->hadir === true)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Hadir</span>
                                    @elseif ($piket->hadir === false)
                                        <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Tidak Hadir</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Belum</span>
                                    @endif
                                </td>
                                @if ($canManage)
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('jadwal-pikets.edit', $piket) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                            <form method="POST" action="{{ route('jadwal-pikets.destroy', $piket) }}" onsubmit="return confirm('Hapus jadwal piket ini?')">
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
                                <td colspan="{{ $canManage ? 7 : 6 }}" class="px-5 py-8 text-center text-slate-500">Jadwal piket tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($jadwalPikets->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $jadwalPikets->links() }}</div>
            @endif
        </div>
    </div>
@endsection
