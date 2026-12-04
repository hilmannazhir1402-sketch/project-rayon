<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'rayon_id', 'judul', 'isi', 'tanggal_kegiatan', 'lokasi', 'is_pinned'])]
class Pengumuman extends Model
{
    /**
     * Tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'pengumumans';

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'is_pinned' => 'boolean',
        ];
    }

    /**
     * Ambil pengguna (admin/PS) yang memublikasikan pengumuman ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ambil rayon yang memiliki pengumuman ini.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
