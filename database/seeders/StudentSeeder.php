<?php

namespace Database\Seeders;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        $rayon = Rayon::query()->where('nama_rayon', 'Cicurug 8')->firstOrFail();
        $siswaUser = User::query()->where('username', 'siswa')->first();

        /**
         * Contoh data siswa untuk Rayon Cicurug 8.
         *
         * @var list<array{nis: string, nama: string, kelas: string, rombel: string, nomor_hp: string, tanggal_lahir: string}>
         */
        $students = [
            ['nis' => '0051234501', 'nama' => 'Ahmad Fauzi', 'kelas' => '10', 'rombel' => 'PPLG', 'nomor_hp' => '081234567801', 'tanggal' => '2009-04-12'],
            ['nis' => '0051234502', 'nama' => 'Siti Nurhaliza', 'kelas' => '10', 'rombel' => 'PPLG', 'nomor_hp' => '081234567802', 'tanggal' => '2009-08-23'],
            ['nis' => '0041234503', 'nama' => 'Budi Santoso', 'kelas' => '11', 'rombel' => 'TJKT', 'nomor_hp' => '081234567803', 'tanggal' => '2008-02-17'],
            ['nis' => '0041234504', 'nama' => 'Dewi Lestari', 'kelas' => '11', 'rombel' => 'TJKT', 'nomor_hp' => '081234567804', 'tanggal' => '2008-11-05'],
            ['nis' => '0031234505', 'nama' => 'Rizky Pratama', 'kelas' => '12', 'rombel' => 'DKV', 'nomor_hp' => '081234567805', 'tanggal' => '2007-06-30'],
            ['nis' => '0031234506', 'nama' => 'Nadia Putri', 'kelas' => '12', 'rombel' => 'DKV', 'nomor_hp' => '081234567806', 'tanggal' => '2007-01-19'],
            ['nis' => '0051234507', 'nama' => 'Fajar Ramadhan', 'kelas' => '10', 'rombel' => 'TBSM', 'nomor_hp' => '081234567807', 'tanggal' => '2009-09-09'],
            ['nis' => '0041234508', 'nama' => 'Intan Safitri', 'kelas' => '11', 'rombel' => 'MPLB', 'nomor_hp' => '081234567808', 'tanggal' => '2008-03-27'],
            ['nis' => '0031234509', 'nama' => 'Galih Wicaksono', 'kelas' => '12', 'rombel' => 'PPLG', 'nomor_hp' => '081234567809', 'tanggal' => '2007-12-14'],
        ];

        foreach ($students as $index => $student) {
            Student::query()->updateOrCreate(
                ['nis' => $student['nis']],
                [
                    'user_id' => $index === 0 ? $siswaUser?->id : null,
                    'rayon_id' => $rayon->id,
                    'nama' => $student['nama'],
                    'kelas' => $student['kelas'],
                    'rombel' => $student['rombel'],
                    'nomor_hp' => $student['nomor_hp'],
                    'tanggal' => $student['tanggal'],
                ]
            );
        }
    }
}
