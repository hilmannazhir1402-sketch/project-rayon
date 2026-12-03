<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'rayon_id', 'judul', 'isi', 'tanggal_kegiatan', 'lokasi', 'is_pinned'])]
class Pengumuman extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengumumans';

    /**
     * Get the attributes that should be cast.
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
     * Get the user (admin/PS) who published this announcement.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rayon this announcement belongs to.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
