<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\ActivityLog;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Bangun kueri Eloquent Student yang sudah difilter dan diurutkan untuk daftar dan ekspor.
     *
     * @return Builder<Student>
     */
    public static function filteredQuery(Request $request): Builder
    {
        $search = $request->string('search')->trim()->toString();
        $rayonId = $request->integer('rayon_id');
        $kelas = $request->string('kelas')->trim()->toString();
        $rombel = $request->string('rombel')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $allowedSorts = ['nama', 'nis', 'kelas', 'rombel', 'tanggal', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'nama';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        return Student::query()
            ->with(['rayon:id,nama_rayon', 'user:id,username,email', 'kehadiranHariIni:id,student_id,tanggal,status'])
            ->when($search !== '', static function (Builder $query) use ($search): void {
                $query->where(static function (Builder $sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->when($rayonId > 0, static fn (Builder $query): Builder => $query->where('rayon_id', $rayonId))
            ->when($kelas !== '', static fn (Builder $query): Builder => $query->where('kelas', $kelas))
            ->when($rombel !== '', static fn (Builder $query): Builder => $query->where('rombel', $rombel))
            ->when($status !== '', static function (Builder $query) use ($status): void {
                if ($status === 'belum') {
                    $query->whereDoesntHave('kehadiranHariIni');

                    return;
                }

                $query->whereHas('kehadiranHariIni', static fn (Builder $kehadiranQuery): Builder => $kehadiranQuery->where('status', $status));
            })
            ->orderBy($sort, $direction);
    }

    /**
     * Tampilkan daftar siswa.
     */
    public function index(Request $request): View
    {
        $students = self::filteredQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
            'rombels' => Student::query()->select('rombel')->distinct()->orderBy('rombel')->pluck('rombel'),
            'filters' => [
                'search' => $request->string('search')->trim()->toString(),
                'rayon_id' => $request->string('rayon_id')->toString(),
                'kelas' => $request->string('kelas')->toString(),
                'rombel' => $request->string('rombel')->toString(),
                'status' => $request->string('status')->toString(),
                'sort' => $request->string('sort')->toString() ?: 'nama',
                'direction' => $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc',
            ],
        ]);
    }

    /**
     * Tampilkan formulir untuk menambah siswa baru.
     */
    public function create(): View
    {
        return view('students.create', [
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Simpan siswa baru beserta akun pengguna opsional dalam satu DB transaction.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $student = DB::transaction(function () use ($validated, $request): Student {
            $userId = null;

            if (! empty($validated['create_account'])) {
                $user = User::query()->create([
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => User::ROLE_SISWA,
                ]);
                $userId = $user->id;
            }

            $student = Student::query()->create([
                'user_id' => $userId,
                'rayon_id' => $validated['rayon_id'],
                'nis' => $validated['nis'],
                'nama' => $validated['nama'],
                'kelas' => $validated['kelas'],
                'rombel' => $validated['rombel'],
                'nomor_hp' => $validated['nomor_hp'] ?? null,
                'tanggal' => $validated['tanggal'] ?? null,
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Siswa',
                'deskripsi' => "Menambahkan siswa {$student->nama} (NIS: {$student->nis}).",
            ]);

            return $student;
        });

        return redirect()
            ->route('students.index')
            ->with('success', "Data siswa \"{$student->nama}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan siswa yang dipilih beserta riwayatnya.
     */
    public function show(Student $student): View
    {
        $student->load([
            'rayon:id,nama_rayon',
            'user:id,username,email',
            'kehadirans' => static fn ($query) => $query->orderByDesc('tanggal')->limit(10),
            'jadwalPikets' => static fn ($query) => $query->orderBy('hari'),
        ]);

        return view('students.show', [
            'student' => $student,
        ]);
    }

    /**
     * Tampilkan formulir untuk mengubah siswa yang dipilih.
     */
    public function edit(Student $student): View
    {
        $student->load('user:id,username,email');

        return view('students.edit', [
            'student' => $student,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Perbarui siswa yang dipilih beserta akun pengguna terkait dalam satu DB transaction.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($student, $validated, $request): void {
            $student->update([
                'rayon_id' => $validated['rayon_id'],
                'nis' => $validated['nis'],
                'nama' => $validated['nama'],
                'kelas' => $validated['kelas'],
                'rombel' => $validated['rombel'],
                'nomor_hp' => $validated['nomor_hp'] ?? null,
                'tanggal' => $validated['tanggal'] ?? null,
            ]);

            if ($student->user_id !== null && (! empty($validated['username']) || ! empty($validated['email']))) {
                $userUpdates = array_filter([
                    'username' => $validated['username'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'password' => ! empty($validated['password']) ? $validated['password'] : null,
                ], static fn ($value): bool => $value !== null);

                if ($userUpdates !== []) {
                    $student->user()->update($userUpdates);
                }
            }

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Siswa',
                'deskripsi' => "Memperbarui data siswa {$student->nama} (NIS: {$student->nis}).",
            ]);
        });

        return redirect()
            ->route('students.index')
            ->with('success', "Data siswa \"{$student->nama}\" berhasil diperbarui.");
    }

    /**
     * Hapus siswa yang dipilih dalam satu DB transaction.
     */
    public function destroy(Request $request, Student $student): RedirectResponse
    {
        DB::transaction(function () use ($student, $request): void {
            $nama = $student->nama;
            $linkedUser = $student->user;
            $student->delete();

            if ($linkedUser !== null && $linkedUser->isSiswa()) {
                $linkedUser->delete();
            }

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Siswa',
                'deskripsi' => "Menghapus data siswa \"{$nama}\".",
            ]);
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
