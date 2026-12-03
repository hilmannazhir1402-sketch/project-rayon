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
    /** Attendance status: present. */
    public const STATUS_HADIR = 'hadir';

    /** Attendance status: sick. */
    public const STATUS_SAKIT = 'sakit';

    /** Attendance status: permitted absence. */
    public const STATUS_IZIN = 'izin';

    /** Attendance status: absent without permission. */
    public const STATUS_ALPA = 'alpa';

    /** @use HasFactory<KehadiranFactory> */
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
     * Get the student this attendance record belongs to.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
