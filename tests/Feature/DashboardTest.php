<?php

namespace Tests\Feature;

use App\Models\KasRayon;
use App\Models\Kehadiran;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_current_project_summaries(): void
    {
        $user = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create(['nama_rayon' => 'Cicurug Uji']);
        $student = Student::factory()->for($rayon)->create(['nama' => 'Siswa Uji']);

        Kehadiran::factory()->for($student)->create([
            'tanggal' => today(),
            'status' => Kehadiran::STATUS_HADIR,
        ]);
        Kehadiran::factory()->for($student)->create([
            'tanggal' => today(),
            'status' => Kehadiran::STATUS_SAKIT,
        ]);
        KasRayon::factory()->for($rayon)->create([
            'jenis' => KasRayon::JENIS_PEMASUKAN,
            'nominal' => 100_000,
        ]);
        KasRayon::factory()->for($rayon)->create([
            'jenis' => KasRayon::JENIS_PENGELUARAN,
            'nominal' => 25_000,
        ]);

        $response = $this->actingAs($user)->withoutVite()->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('studentsCount', 1)
            ->assertViewHas('rayonsCount', 1)
            ->assertViewHas('attendanceCounts', [
                Kehadiran::STATUS_HADIR => 1,
                Kehadiran::STATUS_SAKIT => 1,
            ])
            ->assertViewHas('cashBalance', 75_000)
            ->assertSee('Siswa Uji')
            ->assertSee('Cicurug Uji')
            ->assertSee('Rp 75.000');
    }
}
