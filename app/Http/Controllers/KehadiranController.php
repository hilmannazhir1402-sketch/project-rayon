<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKehadiranRequest;
use App\Http\Requests\UpdateKehadiranRequest;
use App\Models\ActivityLog;
use App\Models\Kehadiran;
use App\Models\Rayon;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KehadiranController extends Controller
{
    /**
     * Bangun kueri Eloquent Kehadiran yang sudah difilter dan diurutkan untuk daftar dan ekspor.
     *
     * @return Builder<Kehadiran>
     */
    public static function filteredQuery(Request $request): Builder
    {
        $search = $request->string('search')->trim()->toString();
        $rayonId = $request->integer('rayon_id');
        $status = $request->string('status')->trim()->toString();
        $kelas = $request->string('kelas')->trim()->toString();
        $tanggalDari = $request->string('tanggal_dari')->trim()->toString();
        $tanggalSampai = $request->string('tanggal_sampai')->trim()->toString();

        $allowedSorts = ['tanggal', 'status', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'tanggal';
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        return Kehadiran::query()
            ->with([
                'student:id,rayon_id,nis,nama,kelas,rombel',
                'student.rayon:id,nama_rayon',
            ])
            ->when($search !== '', static function (Builder $query) use ($search): void {
                $query->whereHas('student', static function (Builder $studentQuery) use ($search): void {
                    $studentQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->when($rayonId > 0, static function (Builder $query) use ($rayonId): void {
                $query->whereHas('student', static fn (Builder $studentQuery): Builder => $studentQuery->where('rayon_id', $rayonId));
            })
            ->when($status !== '', static fn (Builder $query): Builder => $query->where('status', $status))
            ->when($kelas !== '', static function (Builder $query) use ($kelas): void {
                $query->whereHas('student', static fn (Builder $studentQuery): Builder => $studentQuery->where('kelas', $kelas));
            })
            ->when($tanggalDari !== '', static fn (Builder $query): Builder => $query->whereDate('tanggal', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', static fn (Builder $query): Builder => $query->whereDate('tanggal', '<=', $tanggalSampai))
            ->orderBy($sort, $direction)
            ->orderByDesc('id');
    }

    /**
     * Tetapkan filter rekap bulanan (bulan, periode, dan kelas).
     *
     * @return array{0: string, 1: Carbon, 2: Carbon, 3: string}
     */
    public static function resolveRecapFilters(Request $request): array
    {
        $bulan = $request->string('bulan')->trim()->toString();

        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $startOfMonth = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $recapKelas = $request->string('recap_kelas')->trim()->toString();

        return [$bulan, $startOfMonth, $endOfMonth, $recapKelas];
    }

    /**
     * Bangun rekap kehadiran bulanan untuk setiap siswa.
     *
     * @return Collection<int, Student>
     */
    public static function monthlyRecap(Request $request): Collection
    {
        [, $startOfMonth, $endOfMonth, $recapKelas] = self::resolveRecapFilters($request);

        return Student::query()
            ->with('rayon:id,nama_rayon')
            ->when($recapKelas !== '', static fn (Builder $query): Builder => $query->where('kelas', $recapKelas))
            ->withCount([
                'kehadirans as total_bulan' => static fn (Builder $query): Builder => $query->whereBetween('tanggal', [$startOfMonth->toDateString(), $endOfMonth->toDateString()]),
                'kehadirans as hadir_bulan' => static fn (Builder $query): Builder => $query->whereBetween('tanggal', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])->where('status', Kehadiran::STATUS_HADIR),
                'kehadirans as sakit_bulan' => static fn (Builder $query): Builder => $query->whereBetween('tanggal', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])->where('status', Kehadiran::STATUS_SAKIT),
                'kehadirans as izin_bulan' => static fn (Builder $query): Builder => $query->whereBetween('tanggal', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])->where('status', Kehadiran::STATUS_IZIN),
                'kehadirans as alpa_bulan' => static fn (Builder $query): Builder => $query->whereBetween('tanggal', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])->where('status', Kehadiran::STATUS_ALPA),
            ])
            ->orderBy('nama')
            ->get()
            ->map(static function (Student $student): Student {
                $total = (int) $student->total_bulan;
                $percentage = $total > 0 ? round(((int) $student->hadir_bulan / $total) * 100, 1) : null;

                $student->setAttribute('persentase', $percentage);
                $student->setAttribute('label_disiplin', match (true) {
                    $percentage === null => 'Belum ada data',
                    $percentage >= 90 => 'Sangat Disiplin',
                    $percentage >= 75 => 'Disiplin',
                    $percentage >= 60 => 'Cukup',
                    default => 'Perlu Pembinaan',
                });

                return $student;
            });
    }

    /**
     * Tampilkan daftar catatan kehadiran.
     */
    public function index(Request $request): View
    {
        $baseQuery = self::filteredQuery($request);

        $summaryCounts = (clone $baseQuery)
            ->reorder()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(static fn (int|string $total): int => (int) $total)
            ->all();

        $kehadirans = $baseQuery->paginate(12)->withQueryString();

        [$bulan, , , $recapKelas] = self::resolveRecapFilters($request);

        $recapKehadiran = self::monthlyRecap($request);

        return view('kehadirans.index', [
            'kehadirans' => $kehadirans,
            'summaryCounts' => $summaryCounts,
            'recapKehadiran' => $recapKehadiran,
            'bulan' => $bulan,
            'recapKelas' => $recapKelas,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
            'filters' => [
                'search' => $request->string('search')->trim()->toString(),
                'rayon_id' => $request->string('rayon_id')->toString(),
                'status' => $request->string('status')->toString(),
                'kelas' => $request->string('kelas')->toString(),
                'tanggal_dari' => $request->string('tanggal_dari')->toString(),
                'tanggal_sampai' => $request->string('tanggal_sampai')->toString(),
                'sort' => $request->string('sort')->toString() ?: 'tanggal',
                'direction' => $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc',
            ],
        ]);
    }

    /**
     * Tampilkan formulir untuk mencatat kehadiran baru.
     */
    public function create(): View
    {
        return view('kehadirans.create', [
            'students' => Student::query()
                ->with('rayon:id,nama_rayon')
                ->select('id', 'rayon_id', 'nis', 'nama', 'kelas', 'rombel')
                ->orderBy('nama')
                ->get(),
        ]);
    }

    /**
     * Simpan catatan kehadiran baru dalam satu DB transaction.
     */
    public function store(StoreKehadiranRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $kehadiran = DB::transaction(function () use ($validated, $request): Kehadiran {
            $kehadiran = Kehadiran::query()->create($validated);
            $kehadiran->load('student:id,nama');

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Kehadiran',
                'deskripsi' => "Mencatat kehadiran {$kehadiran->student?->nama} tanggal {$kehadiran->tanggal->format('Y-m-d')} ({$kehadiran->status}).",
            ]);

            return $kehadiran;
        });

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil disimpan.');
    }

    /**
     * Tampilkan formulir untuk mengubah catatan kehadiran.
     */
    public function edit(Kehadiran $kehadiran): View
    {
        return view('kehadirans.edit', [
            'kehadiran' => $kehadiran,
            'students' => Student::query()
                ->with('rayon:id,nama_rayon')
                ->select('id', 'rayon_id', 'nis', 'nama', 'kelas', 'rombel')
                ->orderBy('nama')
                ->get(),
        ]);
    }

    /**
     * Perbarui catatan kehadiran yang dipilih dalam satu DB transaction.
     */
    public function update(UpdateKehadiranRequest $request, Kehadiran $kehadiran): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($kehadiran, $validated, $request): void {
            $kehadiran->update($validated);
            $kehadiran->load('student:id,nama');

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Kehadiran',
                'deskripsi' => "Memperbarui kehadiran {$kehadiran->student?->nama} tanggal {$kehadiran->tanggal->format('Y-m-d')} ({$kehadiran->status}).",
            ]);
        });

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    /**
     * Hapus catatan kehadiran yang dipilih dalam satu DB transaction.
     */
    public function destroy(Request $request, Kehadiran $kehadiran): RedirectResponse
    {
        DB::transaction(function () use ($kehadiran, $request): void {
            $kehadiran->load('student:id,nama');
            $deskripsi = "Menghapus kehadiran {$kehadiran->student?->nama} tanggal {$kehadiran->tanggal->format('Y-m-d')}.";
            $kehadiran->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Kehadiran',
                'deskripsi' => $deskripsi,
            ]);
        });

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
