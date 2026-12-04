<?php

namespace Database\Seeders;

use App\Models\KasRayon;
use App\Models\Rayon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KasRayonSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        $rayon = Rayon::query()->where('nama_rayon', 'Cicurug 8')->firstOrFail();

        /**
         * Contoh transaksi kas rayon.
         *
         * @var list<array{tanggal: string, keterangan: string, jenis: string, nominal: int}>
         */
        $transactions = [
            ['tanggal' => '2026-11-01', 'keterangan' => 'Iuran rutin siswa bulan November', 'jenis' => KasRayon::JENIS_PEMASUKAN, 'nominal' => 900000],
            ['tanggal' => '2026-11-05', 'keterangan' => 'Pembelian sapu dan kain pel', 'jenis' => KasRayon::JENIS_PENGELUARAN, 'nominal' => 150000],
            ['tanggal' => '2026-11-12', 'keterangan' => 'Iuran tambahan kegiatan rayon', 'jenis' => KasRayon::JENIS_PEMASUKAN, 'nominal' => 250000],
            ['tanggal' => '2026-11-18', 'keterangan' => 'Pembelian sabun cuci dan pembersih lantai', 'jenis' => KasRayon::JENIS_PENGELUARAN, 'nominal' => 120000],
            ['tanggal' => '2026-11-25', 'keterangan' => 'Donasi kas rayon', 'jenis' => KasRayon::JENIS_PEMASUKAN, 'nominal' => 100000],
            ['tanggal' => '2026-11-28', 'keterangan' => 'Pembelian alat tulis untuk kegiatan', 'jenis' => KasRayon::JENIS_PENGELUARAN, 'nominal' => 75000],
        ];

        foreach ($transactions as $transaction) {
            $kas = KasRayon::query()
                ->where('rayon_id', $rayon->id)
                ->whereDate('tanggal', $transaction['tanggal'])
                ->where('keterangan', $transaction['keterangan'])
                ->first();

            if ($kas !== null) {
                $kas->update([
                    'jenis' => $transaction['jenis'],
                    'nominal' => $transaction['nominal'],
                ]);

                continue;
            }

            KasRayon::query()->create([
                'rayon_id' => $rayon->id,
                'tanggal' => $transaction['tanggal'],
                'keterangan' => $transaction['keterangan'],
                'jenis' => $transaction['jenis'],
                'nominal' => $transaction['nominal'],
            ]);
        }
    }
}
