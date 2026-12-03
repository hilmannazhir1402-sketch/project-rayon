@extends('exports.layout')

@section('title', 'Laporan Jadwal Piket')
@section('report-subtitle', 'Laporan Jadwal Piket Kebersihan Rayon')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Nama Siswa</th>
                <th>Kelas / Rombel</th>
                <th>Rayon</th>
                <th>Area Tanggung Jawab</th>
                <th>Status Piket</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwalPikets as $index => $piket)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ ucfirst($piket->hari) }}</td>
                    <td>{{ $piket->student?->nama ?? '-' }}</td>
                    <td>{{ $piket->student?->kelas }} / {{ $piket->student?->rombel }}</td>
                    <td>{{ $piket->student?->rayon?->nama_rayon ?? '-' }}</td>
                    <td>{{ ucfirst($piket->area_tanggung_jawab) }}</td>
                    <td>{{ $piket->hadir === true ? 'Hadir' : ($piket->hadir === false ? 'Tidak Hadir' : 'Belum') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada jadwal piket.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
