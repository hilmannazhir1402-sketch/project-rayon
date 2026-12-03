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
     * Get the attributes that should be cast.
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
     * Get the user account linked to this student, if any.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rayon this student belongs to.
     *
     * @return BelongsTo<Rayon, $this>
     */
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    /**
     * Get the attendance records for this student.
     *
     * @return HasMany<Kehadiran, $this>
     */
    public function kehadirans(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    /**
     * Get the attendance record for today, if already recorded.
     *
     * @return HasOne<Kehadiran, $this>
     */
    public function kehadiranHariIni(): HasOne
    {
        return $this->hasOne(Kehadiran::class)->whereDate('tanggal', today());
    }

    /**
     * Get the piket (cleaning duty) schedules for this student.
     *
     * @return HasMany<JadwalPiket, $this>
     */
    public function jadwalPikets(): HasMany
    {
        return $this->hasMany(JadwalPiket::class);
    }
}
