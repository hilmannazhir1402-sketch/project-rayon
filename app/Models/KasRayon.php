<?php

namespace App\Models;

use Database\Factories\KasRayonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['rayon_id', 'tanggal', 'keterangan', 'jenis', 'nominal'])]
class KasRayon extends Model
{
    /** Jenis transaksi: pemasukan. */
    public const JENIS_PEMASUKAN = 'pemasukan';

    /** Jenis transaksi: pengeluaran. */
    public const JENIS_PENGELUARAN = 'pengeluaran';

    /** @use HasFactory<KasRayonFactory> */
    use HasFactory;

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'integer',
        ];
    }

    /**
     * Ambil rayon yang memiliki transaksi ini.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
