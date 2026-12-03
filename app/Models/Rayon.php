<?php

namespace App\Models;

use Database\Factories\RayonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_rayon', 'saldo_kas'])]
class Rayon extends Model
{
    /** @use HasFactory<RayonFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'saldo_kas' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'saldo_kas' => 'integer',
        ];
    }

    /**
     * Get the students belonging to this rayon.
     *
     * @return HasMany<Student, $this>
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the PS (Pengurus Student) members belonging to this rayon.
     *
     * @return HasMany<Ps, $this>
     */
    public function ps(): HasMany
    {
        return $this->hasMany(Ps::class);
    }

    /**
     * Get the kas rayon transactions for this rayon.
     *
     * @return HasMany<KasRayon, $this>
     */
    public function kasRayons(): HasMany
    {
        return $this->hasMany(KasRayon::class);
    }

    /**
     * Get the trigger-generated audit logs for this rayon's cash transactions.
     *
     * @return HasMany<KasAuditLog, $this>
     */
    public function kasAuditLogs(): HasMany
    {
        return $this->hasMany(KasAuditLog::class);
    }

    /**
     * Get the announcements published for this rayon.
     *
     * @return HasMany<Pengumuman, $this>
     */
    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class);
    }
}
