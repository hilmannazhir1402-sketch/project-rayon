<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        $rayon = Rayon::query()->where('nama_rayon', 'Cicurug 8')->first();
        $admin = User::query()->where('username', 'admin')->first();
        $ps = User::query()->where('username', 'ps')->first();

        $announcements = [
            [
                'judul' => 'Rapat Evaluasi Bulanan Rayon Cicurug 8',
                'isi' => 'Seluruh anggota rayon wajib menghadiri rapat evaluasi bulanan. Mohon membawa buku catatan dan hadir tepat waktu.',
                'tanggal_kegiatan' => now()->addDays(3)->toDateString(),
                'lokasi' => 'Ruang Kelas X PPLG 1',
                'is_pinned' => true,
                'user_id' => $admin?->id,
            ],
            [
                'judul' => 'Kerja Bakti Minggu Ini',
                'isi' => 'Kerja bakti rayon dilaksanakan setelah jam pelajaran. Petugas piket harian tetap melaksanakan tugas sesuai jadwal, anggota lain membantu area koridor.',
                'tanggal_kegiatan' => now()->addDays(1)->toDateString(),
                'lokasi' => 'Area Rayon Cicurug 8',
                'is_pinned' => false,
                'user_id' => $ps?->id,
            ],
            [
                'judul' => 'Pembagian Rapor Semester',
                'isi' => 'Pembagian rapor semester akan dilaksanakan sesuai jadwal sekolah. Pastikan seluruh administrasi kas rayon sudah diselesaikan sebelum tanggal tersebut.',
                'tanggal_kegiatan' => now()->addDays(10)->toDateString(),
                'lokasi' => 'Aula SMK Wikrama Bogor',
                'is_pinned' => false,
                'user_id' => $admin?->id,
            ],
        ];

        foreach ($announcements as $announcement) {
            Pengumuman::query()->updateOrCreate(
                ['judul' => $announcement['judul'], 'rayon_id' => $rayon?->id],
                $announcement + ['rayon_id' => $rayon?->id]
            );
        }
    }
}
