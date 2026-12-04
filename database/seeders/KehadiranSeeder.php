<?php

namespace Database\Seeders;

use App\Models\Kehadiran;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KehadiranSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        $today = now()->startOfDay();

        $students = Student::query()->get();

        $students->each(function (Student $student, int $index) use ($today): void {
            $todayStatus = match ($index % 9) {
                4 => Kehadiran::STATUS_SAKIT,
                7 => Kehadiran::STATUS_IZIN,
                8 => Kehadiran::STATUS_ALPA,
                default => Kehadiran::STATUS_HADIR,
            };

            $this->seedAttendance($student, $today->toDateString(), $todayStatus);

            for ($daysAgo = 1; $daysAgo <= 3; $daysAgo++) {
                $this->seedAttendance($student, $today->copy()->subDays($daysAgo)->toDateString(), Kehadiran::STATUS_HADIR);
            }
        });
    }

    /**
     * Buat atau perbarui satu catatan kehadiran tanpa duplikat
     * ketika seeder dijalankan lebih dari sekali.
     */
    private function seedAttendance(Student $student, string $tanggal, string $status): void
    {
        $kehadiran = Kehadiran::query()
            ->where('student_id', $student->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($kehadiran !== null) {
            $kehadiran->update(['status' => $status]);

            return;
        }

        Kehadiran::query()->create([
            'student_id' => $student->id,
            'tanggal' => $tanggal,
            'status' => $status,
        ]);
    }
}
