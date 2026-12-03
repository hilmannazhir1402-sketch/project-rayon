<?php

namespace Database\Seeders;

use App\Models\JadwalPiket;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalPiketSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<string> $hariKerja */
        $hariKerja = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];

        /** @var list<string> $areas */
        $areas = ['ruang kelas', 'koridor', 'toilet', 'lapangan', 'peralatan kebersihan'];

        $students = Student::query()->get();

        if ($students->isEmpty()) {
            return;
        }

        foreach ($hariKerja as $hariIndex => $hari) {
            // Assign two students per day, rotating through the roster.
            for ($slot = 0; $slot < 2; $slot++) {
                $student = $students[($hariIndex * 2 + $slot) % $students->count()];

                JadwalPiket::query()->updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'hari' => $hari,
                        'area_tanggung_jawab' => $areas[$hariIndex % count($areas)],
                    ],
                    [
                        'hadir' => ($hariIndex + $slot) % 5 !== 0,
                    ]
                );
            }
        }
    }
}
