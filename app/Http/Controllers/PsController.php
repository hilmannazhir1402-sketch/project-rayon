<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePsRequest;
use App\Http\Requests\UpdatePsRequest;
use App\Models\ActivityLog;
use App\Models\Ps;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PsController extends Controller
{
    /**
     * Tampilkan daftar PS (Pembimbing Siswa) dengan filter, pengurutan, dan eager loading.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $rayonId = $request->integer('rayon_id');
        $allowedSorts = ['nama', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'nama';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        $psList = Ps::query()
            ->with(['rayon:id,nama_rayon', 'user:id,username,email'])
            ->when($search !== '', static fn (Builder $query): Builder => $query->where('nama', 'like', "%{$search}%"))
            ->when($rayonId > 0, static fn (Builder $query): Builder => $query->where('rayon_id', $rayonId))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('ps.index', [
            'psList' => $psList,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
            'filters' => [
                'search' => $search,
                'rayon_id' => $request->string('rayon_id')->toString(),
                'sort' => $sort,
                'direction' => $direction,
            ],
        ]);
    }

    /**
     * Tampilkan formulir untuk menambah data PS baru.
     */
    public function create(): View
    {
        return view('ps.create', [
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Simpan PS baru dan akun pengguna opsional dalam satu DB transaction.
     */
    public function store(StorePsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $ps = DB::transaction(function () use ($validated, $request): Ps {
            $userId = null;

            if (! empty($validated['create_account'])) {
                $user = User::query()->create([
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => User::ROLE_PS,
                ]);
                $userId = $user->id;
            }

            $ps = Ps::query()->create([
                'user_id' => $userId,
                'rayon_id' => $validated['rayon_id'],
                'nama' => $validated['nama'],
                'nomor_hp' => $validated['nomor_hp'] ?? null,
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'PS',
                'deskripsi' => "Menambahkan pembimbing siswa (PS): {$ps->nama}.",
            ]);

            return $ps;
        });

        return redirect()
            ->route('ps.index')
            ->with('success', "Data PS \"{$ps->nama}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan formulir untuk mengubah data PS yang dipilih.
     */
    public function edit(Ps $ps): View
    {
        $ps->load('user:id,username,email');

        return view('ps.edit', [
            'ps' => $ps,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Perbarui PS yang dipilih beserta akun pengguna terkait dalam satu DB transaction.
     */
    public function update(UpdatePsRequest $request, Ps $ps): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($ps, $validated, $request): void {
            $ps->update([
                'rayon_id' => $validated['rayon_id'],
                'nama' => $validated['nama'],
                'nomor_hp' => $validated['nomor_hp'] ?? null,
            ]);

            if ($ps->user_id !== null && (! empty($validated['username']) || ! empty($validated['email']))) {
                $userUpdates = array_filter([
                    'username' => $validated['username'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'password' => ! empty($validated['password']) ? $validated['password'] : null,
                ], static fn ($value): bool => $value !== null);

                if ($userUpdates !== []) {
                    $ps->user()->update($userUpdates);
                }
            }

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'PS',
                'deskripsi' => "Memperbarui data pembimbing siswa (PS): {$ps->nama}.",
            ]);
        });

        return redirect()
            ->route('ps.index')
            ->with('success', "Data PS \"{$ps->nama}\" berhasil diperbarui.");
    }

    /**
     * Hapus PS yang dipilih dalam satu DB transaction.
     */
    public function destroy(Request $request, Ps $ps): RedirectResponse
    {
        DB::transaction(function () use ($ps, $request): void {
            $nama = $ps->nama;
            $linkedUser = $ps->user;
            $ps->delete();

            if ($linkedUser !== null && $linkedUser->isPs()) {
                $linkedUser->delete();
            }

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'PS',
                'deskripsi' => "Menghapus data PS \"{$nama}\".",
            ]);
        });

        return redirect()
            ->route('ps.index')
            ->with('success', 'Data PS berhasil dihapus.');
    }
}
