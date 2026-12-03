@extends('exports.layout')

@section('title', 'Laporan Data Siswa')
@section('report-subtitle', 'Laporan Data Siswa Rayon')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Rombel</th>
                <th>Tanggal</th>
                <th>Rayon</th>
                <th>No. HP</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->nama }}</td>
                    <td>{{ $student->kelas }}</td>
                    <td>{{ $student->rombel }}</td>
                    <td>{{ $student->tanggal?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $student->rayon?->nama_rayon ?? '-' }}</td>
                    <td>{{ $student->nomor_hp ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
