@extends('exports.layout')

@section('title', 'Laporan Kehadiran Siswa')
@section('report-subtitle', 'Laporan Rekap Kehadiran Siswa Rayon')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas / Rombel</th>
                <th>Rayon</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kehadirans as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $item->student?->nis ?? '-' }}</td>
                    <td>{{ $item->student?->nama ?? '-' }}</td>
                    <td>{{ $item->student?->kelas }} / {{ $item->student?->rombel }}</td>
                    <td>{{ $item->student?->rayon?->nama_rayon ?? '-' }}</td>
                    <td>{{ strtoupper($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data kehadiran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
