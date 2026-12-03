@extends('exports.layout')

@section('title', 'Laporan Rekap Kehadiran Bulanan')
@section('report-subtitle', 'Rekap Persentase Kedisiplinan Siswa Rayon · '.$bulan)

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas / Rombel</th>
                <th>Rayon</th>
                <th>H</th>
                <th>S</th>
                <th>I</th>
                <th>A</th>
                <th>Persentase</th>
                <th>Status Disiplin</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recaps as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nis }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kelas }} / {{ $item->rombel }}</td>
                    <td>{{ $item->rayon?->nama_rayon ?? '-' }}</td>
                    <td>{{ $item->hadir_bulan }}</td>
                    <td>{{ $item->sakit_bulan }}</td>
                    <td>{{ $item->izin_bulan }}</td>
                    <td>{{ $item->alpa_bulan }}</td>
                    <td>{{ $item->persentase !== null ? $item->persentase.'%' : '-' }}</td>
                    <td>{{ $item->label_disiplin }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">Tidak ada data rekap kehadiran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
