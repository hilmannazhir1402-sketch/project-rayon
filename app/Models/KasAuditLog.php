<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kas_rayon_id', 'rayon_id', 'aksi', 'jenis', 'nominal', 'saldo_setelah', 'keterangan'])]
class KasAuditLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'saldo_setelah' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Ambil rayon yang terhubung dengan catatan log audit ini.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
