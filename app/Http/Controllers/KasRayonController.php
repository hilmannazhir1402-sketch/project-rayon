<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKasRayonRequest;
use App\Http\Requests\UpdateKasRayonRequest;
use App\Models\ActivityLog;
use App\Models\KasRayon;
use App\Models\Rayon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasRayonController extends Controller
{
    /**
     * Bangun kueri Eloquent KasRayon yang sudah difilter dan diurutkan untuk daftar dan ekspor.
     *
     * @return Builder<KasRayon>
     */
    public static function filteredQuery(Request $request): Builder
    {
        $search = $request->string('search')->trim()->toString();
        $rayonId = $request->integer('rayon_id');
        $jenis = $request->string('jenis')->trim()->toString();
        $tanggalDari = $request->string('tanggal_dari')->trim()->toString();
        $tanggalSampai = $request->string('tanggal_sampai')->trim()->toString();

        $allowedSorts = ['tanggal', 'nominal', 'jenis', 'created_at'];
        $sort = in_array($request->string('sort')->toString(), $allowedSorts, true)
            ? $request->string('sort')->toString()
            : 'tanggal';
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        return KasRayon::query()
            ->with('rayon:id,nama_rayon,saldo_kas')
            ->when($search !== '', static fn (Builder $query): Builder => $query->where('keterangan', 'like', "%{$search}%"))
            ->when($rayonId > 0, static fn (Builder $query): Builder => $query->where('rayon_id', $rayonId))
            ->when($jenis !== '', static fn (Builder $query): Builder => $query->where('jenis', $jenis))
            ->when($tanggalDari !== '', static fn (Builder $query): Builder => $query->whereDate('tanggal', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', static fn (Builder $query): Builder => $query->whereDate('tanggal', '<=', $tanggalSampai))
            ->orderBy($sort, $direction)
            ->orderByDesc('id');
    }

    /**
     * Tampilkan daftar transaksi kas rayon beserta saldo yang disinkronkan trigger.
     */
    public function index(Request $request): View
    {
        $baseQuery = self::filteredQuery($request);

        $totalPemasukan = (int) (clone $baseQuery)
            ->reorder()
            ->where('jenis', KasRayon::JENIS_PEMASUKAN)
            ->sum('nominal');

        $totalPengeluaran = (int) (clone $baseQuery)
            ->reorder()
            ->where('jenis', KasRayon::JENIS_PENGELUARAN)
            ->sum('nominal');

        $kasRayons = $baseQuery->paginate(12)->withQueryString();
        $rayons = Rayon::query()->select('id', 'nama_rayon', 'saldo_kas')->orderBy('nama_rayon')->get();
        $totalSaldo = (int) $rayons->sum('saldo_kas');

        return view('kas_rayons.index', [
            'kasRayons' => $kasRayons,
            'rayons' => $rayons,
            'totalSaldo' => $totalSaldo,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoFiltered' => $totalPemasukan - $totalPengeluaran,
            'filters' => [
                'search' => $request->string('search')->trim()->toString(),
                'rayon_id' => $request->string('rayon_id')->toString(),
                'jenis' => $request->string('jenis')->toString(),
                'tanggal_dari' => $request->string('tanggal_dari')->toString(),
                'tanggal_sampai' => $request->string('tanggal_sampai')->toString(),
                'sort' => $request->string('sort')->toString() ?: 'tanggal',
                'direction' => $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc',
            ],
        ]);
    }

    /**
     * Tampilkan formulir untuk menambah transaksi kas baru.
     */
    public function create(): View
    {
        return view('kas_rayons.create', [
            'rayons' => Rayon::query()->select('id', 'nama_rayon', 'saldo_kas')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Simpan transaksi kas dalam DB::transaction() (2+ tabel: kas_rayons dan activity_logs,
     * ditambah trigger SQL yang memperbarui rayons.saldo_kas serta kas_audit_logs).
     */
    public function store(StoreKasRayonRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request): void {
            /** @var Rayon $rayon */
            $rayon = Rayon::query()->lockForUpdate()->findOrFail($validated['rayon_id']);

            if ($validated['jenis'] === KasRayon::JENIS_PENGELUARAN && $rayon->saldo_kas < (int) $validated['nominal']) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo kas rayon '.$rayon->nama_rayon.' tidak mencukupi (Saldo saat ini: Rp '.number_format($rayon->saldo_kas, 0, ',', '.').').',
                ]);
            }

            $kas = KasRayon::query()->create($validated);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'CREATE',
                'modul' => 'Kas Rayon',
                'deskripsi' => "Transaksi {$kas->jenis} Rp ".number_format($kas->nominal, 0, ',', '.')." untuk {$rayon->nama_rayon}: {$kas->keterangan}",
            ]);
        });

        return redirect()
            ->route('kas-rayons.index')
            ->with('success', 'Transaksi kas rayon berhasil disimpan dan saldo rayon diperbarui otomatis.');
    }

    /**
     * Tampilkan formulir untuk mengubah transaksi kas.
     */
    public function edit(KasRayon $kasRayon): View
    {
        return view('kas_rayons.edit', [
            'kasRayon' => $kasRayon,
            'rayons' => Rayon::query()->select('id', 'nama_rayon', 'saldo_kas')->orderBy('nama_rayon')->get(),
        ]);
    }

    /**
     * Perbarui transaksi kas dalam DB::transaction() dan hitung ulang saldo melalui trigger SQL.
     */
    public function update(UpdateKasRayonRequest $request, KasRayon $kasRayon): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($kasRayon, $validated, $request): void {
            /** @var Rayon $targetRayon */
            $targetRayon = Rayon::query()->lockForUpdate()->findOrFail($validated['rayon_id']);

            $oldDelta = $kasRayon->jenis === KasRayon::JENIS_PEMASUKAN ? $kasRayon->nominal : -$kasRayon->nominal;
            $newDelta = $validated['jenis'] === KasRayon::JENIS_PEMASUKAN ? (int) $validated['nominal'] : -(int) $validated['nominal'];

            $projectedBalance = $kasRayon->rayon_id === $targetRayon->id
                ? $targetRayon->saldo_kas - $oldDelta + $newDelta
                : $targetRayon->saldo_kas + $newDelta;

            if ($projectedBalance < 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Perubahan transaksi menyebabkan saldo kas rayon '.$targetRayon->nama_rayon.' menjadi negatif.',
                ]);
            }

            $kasRayon->update($validated);

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Kas Rayon',
                'deskripsi' => "Memperbarui transaksi kas #{$kasRayon->id} ({$kasRayon->jenis} Rp ".number_format($kasRayon->nominal, 0, ',', '.').") untuk {$targetRayon->nama_rayon}.",
            ]);
        });

        return redirect()
            ->route('kas-rayons.index')
            ->with('success', 'Transaksi kas rayon berhasil diperbarui.');
    }

    /**
     * Hapus transaksi kas dalam DB::transaction() dan kembalikan saldo melalui trigger SQL.
     */
    public function destroy(Request $request, KasRayon $kasRayon): RedirectResponse
    {
        DB::transaction(function () use ($kasRayon, $request): void {
            /** @var Rayon $rayon */
            $rayon = Rayon::query()->lockForUpdate()->findOrFail($kasRayon->rayon_id);
            $deskripsi = "Menghapus transaksi kas {$kasRayon->jenis} Rp ".number_format($kasRayon->nominal, 0, ',', '.')." pada {$rayon->nama_rayon}.";

            $kasRayon->delete();

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'DELETE',
                'modul' => 'Kas Rayon',
                'deskripsi' => $deskripsi,
            ]);
        });

        return redirect()
            ->route('kas-rayons.index')
            ->with('success', 'Transaksi kas rayon berhasil dihapus dan saldo disesuaikan oleh trigger.');
    }
}
