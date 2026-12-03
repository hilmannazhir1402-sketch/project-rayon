@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', $student->nama)
@section('page-subtitle', 'NIS: ' . $student->nis . ' · Rayon ' . ($student->rayon?->nama_rayon ?? '-'))

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-4 sm:grid-cols-3 text-sm">
                <div>
                    <dt class="text-slate-500">Kelas / Rombel</dt>
                    <dd class="mt-1 font-semibold">{{ $student->kelas }} / {{ $student->rombel }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">No. HP</dt>
                    <dd class="mt-1 font-semibold">{{ $student->nomor_hp ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="mt-1 font-semibold">{{ $student->tanggal?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Akun Login</dt>
                    <dd class="mt-1 font-semibold">{{ $student->user ? $student->user->username . ' (' . $student->user->email . ')' : 'Belum tertaut' }}</dd>
                </div>
            </dl>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Riwayat Kehadiran Terbaru</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @forelse ($student->kehadirans as $item)
                        <li class="flex items-center justify-between py-2.5">
                            <span>{{ $item->tanggal->format('d/m/Y') }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase
                                {{ $item->status === 'hadir' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'sakit' ? 'bg-amber-100 text-amber-700' : ($item->status === 'izin' ? 'bg-sky-100 text-sky-700' : 'bg-rose-100 text-rose-700')) }}">
                                {{ $item->status }}
                            </span>
                        </li>
                    @empty
                        <li class="py-4 text-slate-500">Belum ada catatan kehadiran.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Jadwal Piket Siswa</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @forelse ($student->jadwalPikets as $piket)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium capitalize">{{ $piket->hari }}</span>
                            <span class="text-slate-600 capitalize">{{ $piket->area_tanggung_jawab }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-slate-500">Belum memiliki jadwal piket.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <a href="{{ route('students.index') }}" class="inline-block rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">← Kembali ke Data Siswa</a>
    </div>
@endsection
