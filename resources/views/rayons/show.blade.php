@extends('layouts.app')

@section('title', 'Detail Rayon')
@section('page-title', 'Detail Rayon: ' . $rayon->nama_rayon)

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Total Siswa</p>
                <p class="mt-2 text-2xl font-bold">{{ $rayon->students_count }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Total Pembimbing Siswa (PS)</p>
                <p class="mt-2 text-2xl font-bold">{{ $rayon->ps_count }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Saldo Kas (Trigger Synced)</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">Rp {{ number_format($rayon->saldo_kas, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Pembimbing Siswa (PS)</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @forelse ($psList as $ps)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium">{{ $ps->nama }}</span>
                            <span class="text-slate-500">{{ $ps->nomor_hp ?? '-' }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-slate-500">Belum ada PS ditugaskan.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Daftar Siswa (Maks. 10)</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @forelse ($students as $student)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium">{{ $student->nama }}</span>
                            <span class="text-slate-500">{{ $student->kelas }} {{ $student->rombel }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-slate-500">Belum ada siswa di rayon ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <a href="{{ route('rayons.index') }}" class="inline-block rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">← Kembali ke Master Rayon</a>
    </div>
@endsection
