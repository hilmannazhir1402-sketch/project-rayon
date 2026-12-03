@extends('layouts.app')

@section('title', 'Tambah Jadwal Piket')
@section('page-title', 'Tambah Jadwal Piket')

@section('content')
    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('jadwal-pikets.store') }}" class="space-y-4">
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
                <label for="hari" class="block text-sm font-medium text-slate-700">Hari</label>
                <select id="hari" name="hari" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($hariList as $hari)
                        <option value="{{ $hari }}" @selected(old('hari') === $hari)>{{ ucfirst($hari) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="area_tanggung_jawab" class="block text-sm font-medium text-slate-700">Area Tanggung Jawab</label>
                <input id="area_tanggung_jawab" name="area_tanggung_jawab" type="text" value="{{ old('area_tanggung_jawab') }}" required
                       placeholder="Contoh: ruang kelas, koridor, toilet"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-600">Simpan Jadwal</button>
                <a href="{{ route('jadwal-pikets.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
