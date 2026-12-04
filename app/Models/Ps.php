<?php

namespace App\Models;

use Database\Factories\PsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'rayon_id', 'nama', 'nomor_hp'])]
class Ps extends Model
{
    /** @use HasFactory<PsFactory> */
    use HasFactory;

    /**
     * Tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'ps';

    /**
     * Ambil akun pengguna yang terhubung dengan anggota PS ini, jika ada.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ambil rayon tempat anggota PS ini berada.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
