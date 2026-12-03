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
    /** Transaction type: income. */
    public const JENIS_PEMASUKAN = 'pemasukan';

    /** Transaction type: expense. */
    public const JENIS_PENGELUARAN = 'pengeluaran';

    /** @use HasFactory<KasRayonFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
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
     * Get the rayon this transaction belongs to.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
