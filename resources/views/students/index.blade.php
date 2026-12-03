@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa Rayon')
@section('page-subtitle', 'Pengelolaan data siswa dengan ORM filtering, sorting, dan eager loading relasi rayon')

@section('content')
    @php
        $canManage = auth()->user()?->canManageData();
        $exportParams = request()->query();
    @endphp

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama atau NIS..."
                       class="w-52 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">

                <select name="kelas" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Kelas</option>
                    @foreach (['10', '11', '12'] as $kelas)
                        <option value="{{ $kelas }}" @selected($kelas === $filters['kelas'])>Kelas {{ $kelas }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">
                    <option value="">Semua Status Hari Ini</option>
                    @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa', 'belum' => 'Belum Absen'] as $value => $label)
                        <option value="{{ $value }}" @selected($value === $filters['status'])>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('students.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('exports.students.pdf', $exportParams) }}"
                       class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Export PDF
                    </a>
                    <a href="{{ route('students.create') }}"
                       class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                        + Tambah Siswa
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="nis" label="NIS" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="nama" label="Nama Siswa" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="kelas" label="Kelas" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold"><x-sort-link column="rombel" label="Rombel" :currentSort="$filters['sort']" :currentDirection="$filters['direction']" /></th>
                            <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-5 py-3.5 font-semibold">Rayon</th>
                            <th class="px-5 py-3.5 font-semibold">Email</th>
                            <th class="px-5 py-3.5 font-semibold">Status Hari Ini</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $student)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-600">{{ $student->nis }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $student->nama }}
                                    @if ($student->user)
                                        <span class="ml-1.5 rounded bg-sky-50 px-1.5 py-0.5 text-[10px] font-medium text-sky-700">{{ $student->user->username }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $student->kelas }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $student->rombel }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $student->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $student->rayon?->nama_rayon ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $student->user?->email ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $todayStatus = $student->kehadiranHariIni?->status;
                                    @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase
                                        {{ $todayStatus === 'hadir' ? 'bg-emerald-100 text-emerald-700' : ($todayStatus === 'sakit' ? 'bg-amber-100 text-amber-700' : ($todayStatus === 'izin' ? 'bg-sky-100 text-sky-700' : ($todayStatus === 'alpa' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600'))) }}">
                                        {{ $todayStatus ?? 'belum absen' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('students.show', $student) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Detail</a>
                                        @if ($canManage)
                                            <a href="{{ route('students.edit', $student) }}" class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Hapus data siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-slate-500">Data siswa tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($students->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $students->links() }}</div>
            @endif
        </div>
    </div>
@endsection
