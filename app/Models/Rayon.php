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
     * Nilai bawaan atribut untuk model.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'saldo_kas' => 0,
    ];

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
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
     * Ambil siswa yang berada di rayon ini.
     *
     * @return HasMany<Student, $this>
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Ambil anggota PS (Pengurus Siswa) yang berada di rayon ini.
     *
     * @return HasMany<Ps, $this>
     */
    public function ps(): HasMany
    {
        return $this->hasMany(Ps::class);
    }

    /**
     * Ambil transaksi kas rayon untuk rayon ini.
     *
     * @return HasMany<KasRayon, $this>
     */
    public function kasRayons(): HasMany
    {
        return $this->hasMany(KasRayon::class);
    }

    /**
     * Ambil log audit hasil trigger untuk transaksi kas rayon ini.
     *
     * @return HasMany<KasAuditLog, $this>
     */
    public function kasAuditLogs(): HasMany
    {
        return $this->hasMany(KasAuditLog::class);
    }

    /**
     * Ambil pengumuman yang dipublikasikan untuk rayon ini.
     *
     * @return HasMany<Pengumuman, $this>
     */
    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class);
    }
}
