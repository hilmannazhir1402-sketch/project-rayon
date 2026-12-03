<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJadwalPiketRequest;
use App\Http\Requests\UpdateJadwalPiketRequest;
use App\Models\ActivityLog;
use App\Models\JadwalPiket;
use App\Models\Rayon;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalPiketController extends Controller
{
    /**
     * Build a filtered & sorted JadwalPiket Eloquent query for index and exports.
     *
     * @return Builder<JadwalPiket>
     */
    public static function filteredQuery(Request $request): Builder
    {
        $search = $request->string('search')->trim()->toString();
        $hari = $request->string('hari')->trim()->toString();
        $rayonId = $request->integer('rayon_id');

        $allowedSorts = ['hari', 'area_tanggung_jawab', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'hari';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        return JadwalPiket::query()
            ->with([
                'student:id,rayon_id,nis,nama,kelas,rombel',
                'student.rayon:id,nama_rayon',
            ])
            ->when($search !== '', static function (Builder $query) use ($search): void {
                $query->where(static function (Builder $sub) use ($search): void {
                    $sub->where('area_tanggung_jawab', 'like', "%{$search}%")
                        ->orWhereHas('student', static function (Builder $studentQuery) use ($search): void {
                            $studentQuery->where('nama', 'like', "%{$search}%")
                                ->orWhere('nis', 'like', "%{$search}%");
                        });
                });
            })
            ->when($hari !== '', static fn (Builder $query): Builder => $query->where('hari', $hari))
            ->when($rayonId > 0, static function (Builder $query) use ($rayonId): void {
                $query->whereHas('student', static fn (Builder $studentQuery): Builder => $studentQuery->where('rayon_id', $rayonId));
            })
            ->orderBy($sort, $direction)
            ->orderBy('id');
    }

    /**
     * Display a listing of piket schedules.
     */
    public function index(Request $request): View
    {
        $baseQuery = self::filteredQuery($request);

        $jadwalPikets = (clone $baseQuery)->paginate(12)->withQueryString();

        $weeklyBoard = (clone $baseQuery)
            ->orderBy('id')
            ->get()
            ->groupBy('hari');

        return view('jadwal_pikets.index', [
            'jadwalPikets' => $jadwalPikets,
            'weeklyBoard' => $weeklyBoard,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
            'hariList' => JadwalPiket::HARI_LIST,
            'filters' => [
                'search' => $request->string('search')->trim()->toString(),
                'hari' => $request->string('hari')->toString(),
                'rayon_id' => $request->string('rayon_id')->toString(),
                'sort' => $request->string('sort')->toString() ?: 'hari',
                'direction' => $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc',
            ],
        ]);
    }

    /**
     * Show the form for creating a new piket schedule.
     */
    public function create(): View
    {
        return view('jadwal_pikets.create', [
            'students' => Student::query()
                ->with('rayon:id,nama_rayon')
                ->select('id', 'rayon_id', 'nis', 'nama', 'kelas', 'rombel')
                ->orderBy('nama')
                ->get(),
            'hariList' => JadwalPiket::HARI_LIST,
        ]);
    }

    /**
     * Store a newly created piket schedule inside a DB transaction.
     */
    public function store(StoreJadwalPiketRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request): void {
            $piket = JadwalPiket::query()->create($validated);
            $piket->load('student:id,nama');

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Jadwal Piket',
                'deskripsi' => "Menambahkan jadwal piket {$piket->student?->nama} hari {$piket->hari} ({$piket->area_tanggung_jawab}).",
            ]);
        });

        return redirect()
            ->route('jadwal-pikets.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a piket schedule.
     */
    public function edit(JadwalPiket $jadwalPiket): View
    {
        return view('jadwal_pikets.edit', [
            'jadwalPiket' => $jadwalPiket,
            'students' => Student::query()
                ->with('rayon:id,nama_rayon')
                ->select('id', 'rayon_id', 'nis', 'nama', 'kelas', 'rombel')
                ->orderBy('nama')
                ->get(),
            'hariList' => JadwalPiket::HARI_LIST,
        ]);
    }

    /**
     * Update the specified piket schedule inside a DB transaction.
     */
    public function update(UpdateJadwalPiketRequest $request, JadwalPiket $jadwalPiket): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($jadwalPiket, $validated, $request): void {
            $jadwalPiket->update($validated);
            $jadwalPiket->load('student:id,nama');

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Jadwal Piket',
                'deskripsi' => "Memperbarui jadwal piket {$jadwalPiket->student?->nama} hari {$jadwalPiket->hari} ({$jadwalPiket->area_tanggung_jawab}).",
            ]);
        });

        return redirect()
            ->route('jadwal-pikets.index')
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    /**
     * Update whether the student attended the piket duty for this schedule.
     */
    public function updateKehadiran(Request $request, JadwalPiket $jadwalPiket): RedirectResponse
    {
        $validated = $request->validate([
            'hadir' => ['required', 'boolean'],
        ]);

        $hadir = (bool) $validated['hadir'];

        DB::transaction(function () use ($jadwalPiket, $hadir, $request): void {
            $jadwalPiket->update(['hadir' => $hadir]);
            $jadwalPiket->load('student:id,nama');

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Jadwal Piket',
                'deskripsi' => 'Menandai piket '.($jadwalPiket->student?->nama ?? '-').' hari '.$jadwalPiket->hari.' sebagai '.($hadir ? 'hadir' : 'tidak hadir').'.',
            ]);
        });

        return redirect()
            ->route('jadwal-pikets.index')
            ->with('success', 'Status kehadiran piket berhasil diperbarui.');
    }

    /**
     * Remove the specified piket schedule inside a DB transaction.
     */
    public function destroy(Request $request, JadwalPiket $jadwalPiket): RedirectResponse
    {
        DB::transaction(function () use ($jadwalPiket, $request): void {
            $jadwalPiket->load('student:id,nama');
            $deskripsi = "Menghapus jadwal piket {$jadwalPiket->student?->nama} hari {$jadwalPiket->hari}.";
            $jadwalPiket->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Jadwal Piket',
                'deskripsi' => $deskripsi,
            ]);
        });

        return redirect()
            ->route('jadwal-pikets.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}
