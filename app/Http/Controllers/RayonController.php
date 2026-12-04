<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRayonRequest;
use App\Http\Requests\UpdateRayonRequest;
use App\Models\ActivityLog;
use App\Models\Rayon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RayonController extends Controller
{
    /**
     * Tampilkan daftar data master rayon dengan filter dan pengurutan.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $allowedSorts = ['id', 'nama_rayon', 'saldo_kas', 'students_count', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'nama_rayon';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        $rayons = Rayon::query()
            ->withCount(['students', 'ps'])
            ->when($search !== '', static function ($query) use ($search): void {
                $query->where('nama_rayon', 'like', "%{$search}%");
            })
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('rayons.index', [
            'rayons' => $rayons,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    /**
     * Tampilkan formulir untuk menambah rayon baru.
     */
    public function create(): View
    {
        return view('rayons.create');
    }

    /**
     * Simpan rayon baru ke penyimpanan.
     */
    public function store(StoreRayonRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $rayon = DB::transaction(function () use ($validated, $request): Rayon {
            $rayon = Rayon::query()->create([
                'nama_rayon' => $validated['nama_rayon'],
                'saldo_kas' => 0,
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Rayon',
                'deskripsi' => 'Menambahkan master rayon: '.$rayon->nama_rayon.'.',
            ]);

            return $rayon;
        });

        return redirect()
            ->route('rayons.index')
            ->with('success', "Rayon \"{$rayon->nama_rayon}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail rayon yang dipilih.
     */
    public function show(Rayon $rayon): View
    {
        $rayon->loadCount(['students', 'ps', 'kasRayons']);

        return view('rayons.show', [
            'rayon' => $rayon,
            'students' => $rayon->students()->orderBy('nama')->limit(10)->get(),
            'psList' => $rayon->ps()->orderBy('nama')->get(),
        ]);
    }

    /**
     * Tampilkan formulir untuk mengubah rayon yang dipilih.
     */
    public function edit(Rayon $rayon): View
    {
        return view('rayons.edit', [
            'rayon' => $rayon,
        ]);
    }

    /**
     * Perbarui rayon yang dipilih dalam penyimpanan.
     */
    public function update(UpdateRayonRequest $request, Rayon $rayon): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($rayon, $validated, $request): void {
            $oldName = $rayon->nama_rayon;
            $rayon->update(['nama_rayon' => $validated['nama_rayon']]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Rayon',
                'deskripsi' => "Mengubah master rayon dari \"{$oldName}\" menjadi \"{$rayon->nama_rayon}\".",
            ]);
        });

        return redirect()
            ->route('rayons.index')
            ->with('success', "Rayon \"{$rayon->nama_rayon}\" berhasil diperbarui.");
    }

    /**
     * Hapus rayon yang dipilih dari penyimpanan.
     */
    public function destroy(Request $request, Rayon $rayon): RedirectResponse
    {
        if ($rayon->students()->exists() || $rayon->ps()->exists() || $rayon->kasRayons()->exists()) {
            return back()->with('error', "Rayon \"{$rayon->nama_rayon}\" tidak dapat dihapus karena masih memiliki data siswa, PS, atau transaksi kas.");
        }

        DB::transaction(function () use ($rayon, $request): void {
            $nama = $rayon->nama_rayon;
            $rayon->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Rayon',
                'deskripsi' => "Menghapus master rayon \"{$nama}\".",
            ]);
        });

        return redirect()
            ->route('rayons.index')
            ->with('success', 'Data rayon berhasil dihapus.');
    }
}
