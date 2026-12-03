@extends('exports.layout')

@section('title', 'Laporan Kas Rayon')
@section('report-subtitle', 'Laporan Transaksi Kas Rayon')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Rayon</th>
                <th>Jenis</th>
                <th class="text-right">Nominal</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kasRayons as $index => $kas)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kas->tanggal?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $kas->rayon?->nama_rayon ?? '-' }}</td>
                    <td>{{ ucfirst($kas->jenis) }}</td>
                    <td class="text-right">Rp {{ number_format($kas->nominal, 0, ',', '.') }}</td>
                    <td>{{ $kas->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada transaksi kas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total Pemasukan:</strong> Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
        <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        <p><strong>Saldo Akhir (Filtered):</strong> Rp {{ number_format($saldoTotal, 0, ',', '.') }}</p>
    </div>
@endsection
