<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengumumanRequest;
use App\Http\Requests\UpdatePengumumanRequest;
use App\Models\ActivityLog;
use App\Models\Pengumuman;
use App\Models\Rayon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengumumanController extends Controller
{
    /**
     * Display a listing of announcements.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $pengumumans = Pengumuman::query()
            ->with(['user:id,username,role', 'rayon:id,nama_rayon'])
            ->when($search !== '', static function ($query) use ($search): void {
                $query->where(static function ($sub) use ($search): void {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('isi', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        return view('pengumumans.index', [
            'pengumumans' => $pengumumans,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create(): View
    {
        return view('pengumumans.create', [
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Store a newly created announcement inside a DB transaction.
     */
    public function store(StorePengumumanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pengumuman = DB::transaction(function () use ($validated, $request): Pengumuman {
            $pengumuman = Pengumuman::query()->create([
                'user_id' => $request->user()?->id,
                'rayon_id' => $validated['rayon_id'] ?? null,
                'judul' => $validated['judul'],
                'isi' => $validated['isi'],
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? null,
                'lokasi' => $validated['lokasi'] ?? null,
                'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Pengumuman',
                'deskripsi' => "Menambahkan pengumuman \"{$pengumuman->judul}\".",
            ]);

            return $pengumuman;
        });

        return redirect()
            ->route('pengumumans.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil dipublikasikan.");
    }

    /**
     * Show the form for editing an announcement.
     */
    public function edit(Pengumuman $pengumuman): View
    {
        return view('pengumumans.edit', [
            'pengumuman' => $pengumuman,
            'rayons' => Rayon::query()->select('id', 'nama_rayon')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Update the specified announcement inside a DB transaction.
     */
    public function update(UpdatePengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($pengumuman, $validated, $request): void {
            $pengumuman->update([
                'rayon_id' => $validated['rayon_id'] ?? null,
                'judul' => $validated['judul'],
                'isi' => $validated['isi'],
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? null,
                'lokasi' => $validated['lokasi'] ?? null,
                'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Pengumuman',
                'deskripsi' => "Memperbarui pengumuman \"{$pengumuman->judul}\".",
            ]);
        });

        return redirect()
            ->route('pengumumans.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified announcement inside a DB transaction.
     */
    public function destroy(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        DB::transaction(function () use ($pengumuman, $request): void {
            $judul = $pengumuman->judul;
            $pengumuman->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Pengumuman',
                'deskripsi' => "Menghapus pengumuman \"{$judul}\".",
            ]);
        });

        return redirect()
            ->route('pengumumans.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
