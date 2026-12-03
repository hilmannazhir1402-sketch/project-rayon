<?php

namespace Tests\Feature;

use App\Models\JadwalPiket;
use App\Models\KasRayon;
use App\Models\Kehadiran;
use App\Models\Pengumuman;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileAndInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_profile_and_password(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_lama',
            'email' => 'admin.lama@cicurug8.sch.id',
            'password' => 'password',
        ]);

        $this->actingAs($admin)->withoutVite()
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Admin Guru');

        $this->actingAs($admin)->put(route('profile.update'), [
            'username' => 'admin_baru',
            'email' => 'admin.baru@cicurug8.sch.id',
            'nomor_hp' => '081200000000',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'username' => 'admin_baru',
            'email' => 'admin.baru@cicurug8.sch.id',
        ]);

        $this->actingAs($admin)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('passwordbaru', $admin->fresh()->password));
    }

    public function test_student_can_update_rombel_rayon_and_phone_from_profile(): void
    {
        $rayon = Rayon::factory()->create();
        $newRayon = Rayon::factory()->create();
        $user = User::factory()->siswa()->create(['username' => 'siswa_profil']);
        Student::factory()->for($user)->for($rayon)->create([
            'nama' => 'Siswa Profil',
            'rombel' => 'PPLG',
            'nomor_hp' => '081200000001',
        ]);

        $this->actingAs($user)->withoutVite()
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Siswa Profil')
            ->assertSee('NIS');

        $this->actingAs($user)->put(route('profile.update'), [
            'username' => $user->username,
            'email' => $user->email,
            'rombel' => 'TJKT',
            'nomor_hp' => '081299999999',
        ])->assertSessionHasNoErrors()->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'rombel' => 'TJKT',
            'rayon_id' => $rayon->id,
            'nomor_hp' => '081299999999',
        ]);
    }

    public function test_admin_and_ps_can_publish_announcements_while_siswa_is_read_only(): void
    {
        $admin = User::factory()->admin()->create();
        $ps = User::factory()->ps()->create();
        $siswa = User::factory()->siswa()->create();
        $rayon = Rayon::factory()->create();

        $this->actingAs($admin)->get(route('pengumumans.create'))->assertOk();
        $this->actingAs($ps)->get(route('pengumumans.create'))->assertOk();
        $this->actingAs($siswa)->get(route('pengumumans.create'))->assertForbidden();

        $this->actingAs($ps)->post(route('pengumumans.store'), [
            'judul' => 'Kerja Bakti Rayon',
            'isi' => 'Dilaksanakan hari Sabtu di area rayon.',
            'rayon_id' => $rayon->id,
            'tanggal_kegiatan' => now()->addDay()->toDateString(),
            'lokasi' => 'Koridor Sekolah',
            'is_pinned' => '1',
        ])->assertRedirect(route('pengumumans.index'));

        $this->assertDatabaseHas('pengumumans', ['judul' => 'Kerja Bakti Rayon', 'lokasi' => 'Koridor Sekolah']);

        $this->actingAs($siswa)->withoutVite()
            ->get(route('pengumumans.index'))
            ->assertOk()
            ->assertSee('Kerja Bakti Rayon')
            ->assertDontSee('+ Buat Pengumuman');

        $this->actingAs($siswa)->post(route('pengumumans.store'), [])->assertForbidden();
    }

    public function test_dashboard_shows_greeting_and_latest_announcement(): void
    {
        $admin = User::factory()->admin()->create();
        Pengumuman::query()->create([
            'user_id' => $admin->id,
            'judul' => 'Informasi Penting Dashboard',
            'isi' => 'Isi pengumuman untuk dashboard.',
        ]);

        $this->actingAs($admin)->withoutVite()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat Datang, Admin Guru Rayon Cicurug 8!')
            ->assertSee('Informasi Penting Dashboard')
            ->assertSee('Aksi Cepat', false);
    }

    public function test_dashboard_greets_student_with_linked_profile_name(): void
    {
        $rayon = Rayon::factory()->create();
        $user = User::factory()->siswa()->create(['username' => 'siswa_demo']);
        Student::factory()->for($user)->for($rayon)->create(['nama' => 'Ahmad Fauzi']);

        $this->actingAs($user)->withoutVite()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat Datang, Ahmad Fauzi!')
            ->assertDontSee('Selamat Datang, siswa_demo!');
    }

    public function test_student_index_shows_email_and_today_attendance_status_and_filters_it(): void
    {
        $admin = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create();
        $user = User::factory()->siswa()->create(['email' => 'siswa.status@cicurug8.sch.id']);
        $student = Student::factory()->for($user)->for($rayon)->create(['nama' => 'Siswa Hadir']);
        $other = Student::factory()->for($rayon)->create(['nama' => 'Siswa Alpa']);

        Kehadiran::factory()->for($student)->create([
            'tanggal' => today(),
            'status' => Kehadiran::STATUS_HADIR,
        ]);
        Kehadiran::factory()->for($other)->create([
            'tanggal' => today(),
            'status' => Kehadiran::STATUS_ALPA,
        ]);

        $this->actingAs($admin)->withoutVite()
            ->get(route('students.index', ['status' => 'hadir']))
            ->assertOk()
            ->assertSee('Siswa Hadir')
            ->assertSee('siswa.status@cicurug8.sch.id')
            ->assertDontSee('Siswa Alpa');
    }

    public function test_kehadiran_page_shows_monthly_percentage_recap(): void
    {
        $admin = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create();
        $student = Student::factory()->for($rayon)->create(['nama' => 'Siswa Rekap']);

        Kehadiran::factory()->for($student)->create([
            'tanggal' => now()->startOfMonth()->toDateString(),
            'status' => Kehadiran::STATUS_HADIR,
        ]);
        Kehadiran::factory()->for($student)->create([
            'tanggal' => now()->startOfMonth()->addDay()->toDateString(),
            'status' => Kehadiran::STATUS_ALPA,
        ]);

        $this->actingAs($admin)->withoutVite()
            ->get(route('kehadirans.index'))
            ->assertOk()
            ->assertSee('Rekap Kehadiran Bulanan')
            ->assertSee('Siswa Rekap')
            ->assertSee('50%')
            ->assertSee('Perlu Pembinaan');
    }

    public function test_piket_weekly_board_and_kas_total_balance_are_displayed(): void
    {
        $admin = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create(['saldo_kas' => 0]);
        $student = Student::factory()->for($rayon)->create(['nama' => 'Petugas Piket']);

        JadwalPiket::query()->create([
            'student_id' => $student->id,
            'hari' => 'senin',
            'area_tanggung_jawab' => 'koridor',
        ]);

        KasRayon::query()->create([
            'rayon_id' => $rayon->id,
            'tanggal' => today(),
            'keterangan' => 'Iuran kas',
            'jenis' => KasRayon::JENIS_PEMASUKAN,
            'nominal' => 125_000,
        ]);

        $this->actingAs($admin)->withoutVite()
            ->get(route('jadwal-pikets.index'))
            ->assertOk()
            ->assertSee('Papan Piket Pekan Berjalan')
            ->assertSee('Petugas Piket');

        $this->actingAs($admin)->withoutVite()
            ->get(route('kas-rayons.index'))
            ->assertOk()
            ->assertSee('Total Saldo Kas Aktif')
            ->assertSee('Rp 125.000');
    }
}
