<?php

namespace Tests\Feature;

use App\Models\Dokumentasi;
use App\Models\JadwalPiket;
use App\Models\KasRayon;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleSplitTest extends TestCase
{
    use RefreshDatabase;

    public function test_ketua_can_add_cash_and_mark_piket_but_cannot_manage_attendance(): void
    {
        $ketua = User::factory()->ketua()->create();
        $rayon = Rayon::factory()->create(['saldo_kas' => 0]);
        $student = Student::factory()->for($rayon)->create();
        $piket = JadwalPiket::factory()->for($student)->create(['hari' => 'senin']);

        $this->actingAs($ketua)->withoutVite()->get(route('kas-rayons.create'))->assertOk();
        $this->actingAs($ketua)->withoutVite()->get(route('jadwal-pikets.index'))->assertOk();

        $this->actingAs($ketua)->post(route('kas-rayons.store'), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-03',
            'jenis' => KasRayon::JENIS_PEMASUKAN,
            'nominal' => 25_000,
            'keterangan' => 'Iuran anggota',
        ])->assertRedirect(route('kas-rayons.index'));

        $this->assertDatabaseHas('kas_rayons', [
            'rayon_id' => $rayon->id,
            'nominal' => 25_000,
            'keterangan' => 'Iuran anggota',
        ]);

        $this->actingAs($ketua)
            ->patch(route('jadwal-pikets.kehadiran', $piket), ['hadir' => '1'])
            ->assertRedirect(route('jadwal-pikets.index'));

        $this->assertTrue($piket->fresh()->hadir);

        // Ketua tidak boleh membuat kehadiran siswa atau mengelola data master.
        $this->actingAs($ketua)->withoutVite()->get(route('kehadirans.create'))->assertForbidden();
        $this->actingAs($ketua)->withoutVite()->get(route('students.create'))->assertForbidden();
        $this->actingAs($ketua)->withoutVite()->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($ketua)->delete(route('kas-rayons.destroy', KasRayon::first()))->assertForbidden();
    }

    public function test_guru_can_manage_attendance_and_cash(): void
    {
        $guru = User::factory()->guru()->create();
        $rayon = Rayon::factory()->create(['saldo_kas' => 0]);
        $student = Student::factory()->for($rayon)->create();

        $this->actingAs($guru)->withoutVite()->get(route('kehadirans.create'))->assertOk();
        $this->actingAs($guru)->withoutVite()->get(route('students.create'))->assertOk();
        $this->actingAs($guru)->withoutVite()->get(route('rayons.index'))->assertOk();

        $this->actingAs($guru)->post(route('kehadirans.store'), [
            'student_id' => $student->id,
            'tanggal' => '2026-12-03',
            'status' => 'hadir',
        ])->assertRedirect(route('kehadirans.index'));

        $this->assertDatabaseHas('kehadirans', [
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);

        $this->actingAs($guru)->post(route('kas-rayons.store'), [
            'rayon_id' => $rayon->id,
            'tanggal' => '2026-12-03',
            'jenis' => KasRayon::JENIS_PEMASUKAN,
            'nominal' => 10_000,
            'keterangan' => 'Kas masuk',
        ])->assertRedirect(route('kas-rayons.index'));

        $this->assertDatabaseHas('kas_rayons', ['nominal' => 10_000]);
    }

    public function test_only_ps_and_ketua_can_add_documentation_while_everyone_can_view(): void
    {
        Storage::fake('public');

        $guru = User::factory()->guru()->create();
        $ketua = User::factory()->ketua()->create();
        $ps = User::factory()->ps()->create();
        $siswa = User::factory()->siswa()->create();

        $dokumentasi = Dokumentasi::query()->create([
            'user_id' => $ketua->id,
            'judul' => 'Foto Kegiatan',
            'deskripsi' => 'Kegiatan rayon.',
            'foto' => 'dokumentasi/contoh.jpg',
            'tanggal' => '2026-12-03',
        ]);

        foreach ([$guru, $ketua, $ps, $siswa] as $user) {
            $this->actingAs($user)->withoutVite()->get(route('dokumentasis.index'))
                ->assertOk()
                ->assertSee('Foto Kegiatan');
        }

        $this->actingAs($ketua)->withoutVite()->get(route('dokumentasis.create'))->assertOk();
        $this->actingAs($ps)->withoutVite()->get(route('dokumentasis.create'))->assertOk();
        $this->actingAs($guru)->withoutVite()->get(route('dokumentasis.create'))->assertForbidden();
        $this->actingAs($siswa)->withoutVite()->get(route('dokumentasis.create'))->assertForbidden();

        $this->actingAs($ps)->post(route('dokumentasis.store'), [
            'judul' => 'Foto Baru',
            'deskripsi' => 'Dokumentasi baru.',
            'tanggal' => '2026-12-03',
            'foto' => UploadedFile::fake()->image('foto.jpg', 640, 480),
        ])->assertRedirect(route('dokumentasis.index'));

        $this->assertDatabaseHas('dokumentasis', ['judul' => 'Foto Baru']);

        $this->actingAs($siswa)->delete(route('dokumentasis.destroy', $dokumentasi))->assertForbidden();
        $this->actingAs($ketua)->delete(route('dokumentasis.destroy', $dokumentasi))->assertRedirect(route('dokumentasis.index'));
        $this->assertDatabaseMissing('dokumentasis', ['id' => $dokumentasi->id]);
    }
}
