@extends('layouts.app')

@section('title', 'Catat Kehadiran')
@section('page-title', 'Catat Kehadiran Siswa')

@section('content')
    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('kehadirans.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="student_id" class="block text-sm font-medium text-slate-700">Siswa</label>
                <select id="student_id" name="student_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Pilih Siswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                            {{ $student->nama }} ({{ $student->kelas }} {{ $student->rombel }} · {{ $student->rayon?->nama_rayon }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->toDateString()) }}" required
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status Kehadiran</label>
                <select id="status" name="status" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach (['hadir', 'sakit', 'izin', 'alpa'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'hadir') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Simpan Kehadiran</button>
                <a href="{{ route('kehadirans.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
