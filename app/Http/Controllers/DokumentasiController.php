<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Dokumentasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    /**
     * Display the documentation gallery. Every authenticated role may view it.
     */
    public function index(): View
    {
        $dokumentasis = Dokumentasi::query()
            ->with('user:id,username')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12);

        return view('dokumentasis.index', [
            'dokumentasis' => $dokumentasis,
        ]);
    }

    /**
     * Show the form for uploading a new documentation photo.
     */
    public function create(): View
    {
        return view('dokumentasis.create');
    }

    /**
     * Simpan foto dokumentasi yang baru diunggah.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal' => ['nullable', 'date'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $dokumentasi = DB::transaction(function () use ($request, $validated): Dokumentasi {
            $path = $request->file('foto')?->store('dokumentasi', 'public');

            $dokumentasi = Dokumentasi::query()->create([
                'user_id' => $request->user()?->id,
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'foto' => $path,
                'tanggal' => $validated['tanggal'] ?? today()->toDateString(),
            ]);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Dokumentasi',
                'deskripsi' => 'Menambahkan dokumentasi: '.$dokumentasi->judul.'.',
            ]);

            return $dokumentasi;
        });

        return redirect()
            ->route('dokumentasis.index')
            ->with('success', 'Dokumentasi "'.$dokumentasi->judul.'" berhasil ditambahkan.');
    }

    /**
     * Hapus foto dokumentasi beserta berkas penyimpanannya.
     */
    public function destroy(Request $request, Dokumentasi $dokumentasi): RedirectResponse
    {
        DB::transaction(function () use ($request, $dokumentasi): void {
            $judul = $dokumentasi->judul;

            Storage::disk('public')->delete($dokumentasi->foto);
            $dokumentasi->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Dokumentasi',
                'deskripsi' => 'Menghapus dokumentasi: '.$judul.'.',
            ]);
        });

        return redirect()
            ->route('dokumentasis.index')
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
