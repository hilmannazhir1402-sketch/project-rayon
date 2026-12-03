<?php

namespace App\Http\Controllers;

use App\Models\KasRayon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    public function studentsPdf(Request $request): Response
    {
        $students = StudentController::filteredQuery($request)->get();

        $pdf = Pdf::loadView('exports.students-pdf', [
            'students' => $students,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-siswa-rayon.pdf');
    }

    public function kehadiransPdf(Request $request): Response
    {
        $kehadirans = KehadiranController::filteredQuery($request)->get();

        $pdf = Pdf::loadView('exports.kehadirans-pdf', [
            'kehadirans' => $kehadirans,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kehadiran-rayon.pdf');
    }

    public function kehadiransRecapPdf(Request $request): Response
    {
        [$bulan] = KehadiranController::resolveRecapFilters($request);
        $recaps = KehadiranController::monthlyRecap($request);

        $pdf = Pdf::loadView('exports.kehadirans-recap-pdf', [
            'recaps' => $recaps,
            'bulan' => $bulan,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-kehadiran-bulanan-rayon.pdf');
    }

    public function kasRayonsPdf(Request $request): Response
    {
        $kasRayons = KasRayonController::filteredQuery($request)->get();

        $totalPemasukan = $kasRayons
            ->where('jenis', KasRayon::JENIS_PEMASUKAN)
            ->sum('nominal');
        $totalPengeluaran = $kasRayons
            ->where('jenis', KasRayon::JENIS_PENGELUARAN)
            ->sum('nominal');

        $pdf = Pdf::loadView('exports.kas-rayons-pdf', [
            'kasRayons' => $kasRayons,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoTotal' => $totalPemasukan - $totalPengeluaran,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kas-rayon.pdf');
    }

    public function jadwalPiketsPdf(Request $request): Response
    {
        $jadwalPikets = JadwalPiketController::filteredQuery($request)->get();

        $pdf = Pdf::loadView('exports.jadwal-pikets-pdf', [
            'jadwalPikets' => $jadwalPikets,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('jadwal-piket-rayon.pdf');
    }
}
