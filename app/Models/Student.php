<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'rayon_id', 'nis', 'nama', 'kelas', 'rombel', 'nomor_hp', 'tanggal'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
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
        ];
    }

    /**
     * Ambil akun pengguna yang terhubung dengan siswa ini, jika ada.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ambil rayon tempat siswa ini berada.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    /**
     * Ambil catatan kehadiran siswa ini.
     *
     * @return HasMany<Kehadiran, $this>
     */
    public function kehadirans(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    /**
     * Ambil catatan kehadiran hari ini jika sudah dicatat.
     *
     * @return HasOne<Kehadiran, $this>
     */
    public function kehadiranHariIni(): HasOne
    {
        return $this->hasOne(Kehadiran::class)->whereDate('tanggal', today());
    }

    /**
     * Ambil jadwal piket siswa ini.
     *
     * @return HasMany<JadwalPiket, $this>
     */
    public function jadwalPikets(): HasMany
    {
        return $this->hasMany(JadwalPiket::class);
    }
}
