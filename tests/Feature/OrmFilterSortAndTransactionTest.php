<?php

namespace Tests\Feature;

use App\Models\KasAuditLog;
use App\Models\KasRayon;
use App\Models\Kehadiran;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrmFilterSortAndTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_with_orm_filtering_sorting_and_two_table_transaction(): void
    {
        $admin = User::factory()->admin()->create();
        $rayonA = Rayon::factory()->create(['nama_rayon' => 'Cicurug 8']);
        $rayonB = Rayon::factory()->create(['nama_rayon' => 'Tajur 1']);

        // Simpan siswa dan akun pengguna dalam DB::transaction().
        $this->actingAs($admin)->post(route('students.store'), [
            'rayon_id' => $rayonA->id,
            'nis' => '0055667788',
            'nama' => 'Zaki Pratama',
            'kelas' => '11',
            'rombel' => 'PPLG',
            'nomor_hp' => '081234567890',
            'create_account' => '1',
            'username' => 'zaki_pplg',
            'email' => 'zaki@wikrama.sch.id',
            'password' => 'password123',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['nis' => '0055667788', 'nama' => 'Zaki Pratama']);
        $this->assertDatabaseHas('users', ['username' => 'zaki_pplg', 'role' => User::ROLE_SISWA]);
        $this->assertDatabaseHas('activity_logs', ['modul' => 'Siswa', 'aksi' => 'CREATE']);

        Student::factory()->for($rayonB)->create([
            'nama' => 'Andi Wijaya',
            'kelas' => '10',
            'rombel' => 'DKV',
        ]);

        // Filter berdasarkan rayon dan kelas.
        $this->actingAs($admin)->withoutVite()
            ->get(route('students.index', ['rayon_id' => $rayonA->id, 'kelas' => '11', 'sort' => 'nama', 'direction' => 'desc']))
            ->assertOk()
            ->assertSee('Zaki Pratama')
            ->assertDontSee('Andi Wijaya');
    }

    public function test_kas_rayon_trigger_updates_saldo_kas_and_audit_logs_and_transaction_prevents_overdraft(): void
    {
        $ps = User::factory()->ps()->create();
        $rayon = Rayon::factory()->create(['nama_rayon' => 'Cicurug 8', 'saldo_kas' => 0]);

        // 1. Tambahkan pemasukan -> trigger menambah saldo_kas dan mencatat INSERT.
        $this->actingAs($ps)->post(route('kas-rayons.store'), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-01',
            'jenis' => KasRayon::JENIS_PEMASUKAN,
            'nominal' => 200_000,
            'keterangan' => 'Iuran kas Desember',
        ])->assertRedirect(route('kas-rayons.index'));

        $this->assertSame(200_000, $rayon->fresh()->saldo_kas);
        $this->assertDatabaseHas('kas_audit_logs', [
            'rayon_id' => $rayon->id,
            'aksi' => 'INSERT',
            'nominal' => 200_000,
            'saldo_setelah' => 200_000,
        ]);
        $this->assertDatabaseHas('activity_logs', ['modul' => 'Kas Rayon', 'aksi' => 'CREATE']);

        // 2. Coba pengeluaran melebihi saldo_kas -> validasi gagal dan transaksi dibatalkan.
        $this->actingAs($ps)->post(route('kas-rayons.store'), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-02',
            'jenis' => KasRayon::JENIS_PENGELUARAN,
            'nominal' => 500_000,
            'keterangan' => 'Belanja berlebih',
        ])->assertSessionHasErrors('nominal');

        $this->assertSame(200_000, $rayon->fresh()->saldo_kas);
        $this->assertSame(1, KasRayon::query()->count());

        // 3. Pengeluaran valid dan pembaruan -> trigger menghitung ulang saldo_kas.
        $this->actingAs($ps)->post(route('kas-rayons.store'), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-02',
            'jenis' => KasRayon::JENIS_PENGELUARAN,
            'nominal' => 50_000,
            'keterangan' => 'Beli spidol',
        ])->assertRedirect(route('kas-rayons.index'));

        $this->assertSame(150_000, $rayon->fresh()->saldo_kas);

        $expense = KasRayon::query()->where('jenis', KasRayon::JENIS_PENGELUARAN)->firstOrFail();

        $this->actingAs($ps)->put(route('kas-rayons.update', $expense), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-02',
            'jenis' => KasRayon::JENIS_PENGELUARAN,
            'nominal' => 75_000,
            'keterangan' => 'Beli spidol dan penghapus',
        ])->assertRedirect(route('kas-rayons.index'));

        $this->assertSame(125_000, $rayon->fresh()->saldo_kas);

        // 4. Hapus pengeluaran -> trigger mengembalikan saldo_kas menjadi 200_000 dan mencatat DELETE.
        $this->actingAs($ps)->delete(route('kas-rayons.destroy', $expense))
            ->assertRedirect(route('kas-rayons.index'));

        $this->assertSame(200_000, $rayon->fresh()->saldo_kas);
        $this->assertSame(4, KasAuditLog::query()->count());
        $this->assertDatabaseHas('kas_audit_logs', ['aksi' => 'DELETE', 'saldo_setelah' => 200_000]);
    }

    public function test_kehadiran_and_jadwal_piket_filtering_and_validation(): void
    {
        $ps = User::factory()->ps()->create();
        $rayon = Rayon::factory()->create();
        $student = Student::factory()->for($rayon)->create(['nama' => 'Citra Dewi']);

        $this->actingAs($ps)->post(route('kehadirans.store'), [
            'student_id' => $student->id,
            'tanggal' => '2026-12-03',
            'status' => Kehadiran::STATUS_HADIR,
        ])->assertRedirect(route('kehadirans.index'));

        // Duplikat siswa dan tanggal yang sama ditolak.
        $this->actingAs($ps)->post(route('kehadirans.store'), [
            'student_id' => $student->id,
            'tanggal' => '2026-12-03',
            'status' => Kehadiran::STATUS_IZIN,
        ])->assertSessionHasErrors('student_id');

        $this->actingAs($ps)->post(route('jadwal-pikets.store'), [
            'student_id' => $student->id,
            'hari' => 'rabu',
            'area_tanggung_jawab' => 'koridor',
        ])->assertRedirect(route('jadwal-pikets.index'));

        $this->actingAs($ps)->withoutVite()
            ->get(route('jadwal-pikets.index', ['hari' => 'rabu', 'search' => 'Citra']))
            ->assertOk()
            ->assertSee('Citra Dewi')
            ->assertSee('koridor');
    }
}
