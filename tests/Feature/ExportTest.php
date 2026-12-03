<?php

namespace Tests\Feature;

use App\Models\JadwalPiket;
use App\Models\KasRayon;
use App\Models\Kehadiran;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_ps_can_export_pdf_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create(['nama_rayon' => 'Cicurug 8']);
        $student = Student::factory()->for($rayon)->create(['nama' => 'Siswa Ekspor']);
        Kehadiran::factory()->for($student)->create(['tanggal' => '2026-12-03', 'status' => Kehadiran::STATUS_HADIR]);
        JadwalPiket::factory()->for($student)->create(['hari' => 'senin', 'area_tanggung_jawab' => 'kelas']);
        KasRayon::factory()->for($rayon)->create(['jenis' => KasRayon::JENIS_PEMASUKAN, 'nominal' => 50_000]);

        $this->actingAs($admin)->get(route('exports.students.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->actingAs($admin)->get(route('exports.kehadirans.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->actingAs($admin)->get(route('exports.kehadirans.recap.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->actingAs($admin)->get(route('exports.kas-rayons.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->actingAs($admin)->get(route('exports.jadwal-pikets.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_siswa_cannot_access_export_endpoints(): void
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->get(route('exports.students.pdf'))->assertForbidden();
        $this->actingAs($siswa)->get(route('exports.kas-rayons.pdf'))->assertForbidden();
    }
}
