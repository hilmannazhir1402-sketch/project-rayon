<?php

namespace App\Models;

use Database\Factories\JadwalPiketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'hari', 'area_tanggung_jawab', 'hadir'])]
class JadwalPiket extends Model
{
    /** @var list<string> */
    public const HARI_LIST = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];

    /** @use HasFactory<JadwalPiketFactory> */
    use HasFactory;

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hadir' => 'boolean',
        ];
    }

    /**
     * Ambil siswa yang ditugaskan pada jadwal piket ini.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
