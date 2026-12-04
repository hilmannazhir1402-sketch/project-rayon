<?php

namespace App\Models;

use Database\Factories\KehadiranFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'tanggal', 'status'])]
class Kehadiran extends Model
{
    /** Status kehadiran: hadir. */
    public const STATUS_HADIR = 'hadir';

    /** Status kehadiran: sakit. */
    public const STATUS_SAKIT = 'sakit';

    /** Status kehadiran: izin. */
    public const STATUS_IZIN = 'izin';

    /** Status kehadiran: alpa atau tanpa izin. */
    public const STATUS_ALPA = 'alpa';

    /** @use HasFactory<KehadiranFactory> */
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
     * Ambil siswa yang memiliki catatan kehadiran ini.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
