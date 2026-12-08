<?php

namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\KasRayon;
use App\Models\Kehadiran;
use App\Models\Pengumuman;
use App\Models\Ps;
use App\Models\Rayon;
use App\Models\SaranMasukan;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $user?->load(['student:id,user_id,nama', 'ps:id,user_id,nama']);

        $greetingName = match (true) {
            $user?->isGuru() => 'Admin Guru Rayon Cicurug 8',
            $user?->isKetua() => 'Ketua Rayon Cicurug 8',
            $user?->isPs() => $user->ps?->nama ?? $user->username,
            default => $user?->student?->nama ?? $user?->username ?? 'Pengguna',
        };

        $announcements = Pengumuman::query()
            ->with('user:id,username')
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->limit(2)
            ->get();

        $upcomingAgenda = Pengumuman::query()
            ->whereNotNull('tanggal_kegiatan')
            ->whereDate('tanggal_kegiatan', '>=', today())
            ->orderBy('tanggal_kegiatan')
            ->limit(3)
            ->get();

        $attendanceCounts = Kehadiran::query()
            ->whereDate('tanggal', today())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(static fn (int|string $total): int => (int) $total)
            ->all();

        $cashBalance = (int) KasRayon::query()
            ->where('jenis', KasRayon::JENIS_PEMASUKAN)
            ->sum('nominal')
            - (int) KasRayon::query()
                ->where('jenis', KasRayon::JENIS_PENGELUARAN)
                ->sum('nominal');

        $recentStudents = Student::query()
            ->with('rayon:id,nama_rayon')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $hariMap = [
            0 => 'minggu',
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
        ];
        $todayHari = $hariMap[now()->dayOfWeek] ?? 'senin';

        $todayPikets = JadwalPiket::query()
            ->with([
                'student:id,rayon_id,nama,kelas,rombel',
                'student.rayon:id,nama_rayon',
            ])
            ->where('hari', $todayHari)
            ->orderBy('area_tanggung_jawab')
            ->limit(6)
            ->get();

        $rayonsSummary = Rayon::query()
            ->select('id', 'nama_rayon', 'saldo_kas')
            ->withCount(['students', 'ps'])
            ->orderBy('nama_rayon')
            ->get();

        // Prepare cash summary by rayon / type for the summary cards.
        $totalPemasukan = (int) KasRayon::query()
            ->where('jenis', KasRayon::JENIS_PEMASUKAN)
            ->sum('nominal');
        $totalPengeluaran = (int) KasRayon::query()
            ->where('jenis', KasRayon::JENIS_PENGELUARAN)
            ->sum('nominal');

        $canViewSaran = $user?->isKetua() || $user?->isPs();
        $saranMasukans = $canViewSaran
            ? SaranMasukan::query()->with('user:id,username')->orderByDesc('created_at')->limit(20)->get()
            : collect();

        return view('dashboard', [
            'greetingName' => $greetingName,
            'roleLabel' => $user?->roleLabel() ?? 'Pengguna',
            'announcements' => $announcements,
            'upcomingAgenda' => $upcomingAgenda,
            'studentsCount' => Student::query()->count(),
            'rayonsCount' => Rayon::query()->count(),
            'psCount' => Ps::query()->count(),
            'attendanceCounts' => $attendanceCounts,
            'cashBalance' => $cashBalance,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'recentStudents' => $recentStudents,
            'todayHari' => $todayHari,
            'todayPikets' => $todayPikets,
            'rayonsSummary' => $rayonsSummary,
            'canSubmitSaran' => $user?->isSiswa() ?? false,
            'canViewSaran' => $canViewSaran,
            'saranMasukans' => $saranMasukans,
        ]);
    }
}
