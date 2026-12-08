<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_link_an_existing_student_record(): void
    {
        $rayon = Rayon::factory()->create();
        $student = Student::factory()->for($rayon)->create([
            'nis' => '0087654321',
            'user_id' => null,
        ]);

        $this->withoutVite()
            ->get(route('register'))
            ->assertOk()
            ->assertSee('Registrasi Akun Siswa');

        $this->post(route('register.store'), [
            'username' => 'siswa_baru',
            'email' => 'siswa.baru@wikrama.sch.id',
            'nis' => '0087654321',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('registered_username', 'siswa_baru');

        $user = User::query()->where('username', 'siswa_baru')->firstOrFail();

        $this->assertSame(User::ROLE_SISWA, $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertSame($user->id, $student->fresh()->user_id);
        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'aksi' => 'REGISTER',
        ]);
    }

    public function test_student_registration_ignores_an_unknown_or_already_linked_nis(): void
    {
        $rayon = Rayon::factory()->create();
        $linkedUser = User::factory()->siswa()->create();
        $linkedStudent = Student::factory()->for($rayon)->create([
            'nis' => '0011223344',
            'user_id' => $linkedUser->id,
        ]);

        // NIS tidak dikenal: pendaftaran tetap berhasil, hanya tidak terhubung.
        $this->post(route('register.store'), [
            'username' => 'siswa_baru',
            'email' => 'siswa.baru@wikrama.sch.id',
            'nis' => '0000000000',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('registered_username', 'siswa_baru');

        $user = User::query()->where('username', 'siswa_baru')->firstOrFail();
        $this->assertNull($user->student);

        // NIS sudah terhubung ke akun lain: pendaftaran tetap berhasil,
        // tetapi data siswa tidak diambil alih.
        $this->post(route('register.store'), [
            'username' => 'siswa_lain',
            'email' => 'siswa.lain@wikrama.sch.id',
            'nis' => '0011223344',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('registered_username', 'siswa_lain');

        $userLain = User::query()->where('username', 'siswa_lain')->firstOrFail();
        $this->assertNull($userLain->student);
        $this->assertSame($linkedUser->id, $linkedStudent->fresh()->user_id);
    }

    public function test_user_can_login_with_username_or_email_and_logout(): void
    {
        $user = User::factory()->admin()->create([
            'username' => 'admin_uji',
            'email' => 'admin.uji@wikrama.sch.id',
            'password' => 'secret123',
        ]);

        $this->post(route('login.attempt'), [
            'login' => 'admin_uji',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'login' => 'admin.uji@wikrama.sch.id',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_multi_role_middleware_restricts_admin_ps_and_siswa_properly(): void
    {
        $admin = User::factory()->admin()->create();
        $ps = User::factory()->ps()->create();
        $siswa = User::factory()->siswa()->create();

        // Admin dapat mengakses data master rayon, PS, dan log audit.
        $this->actingAs($admin)->withoutVite()->get(route('rayons.index'))->assertOk();
        $this->actingAs($admin)->withoutVite()->get(route('ps.index'))->assertOk();
        $this->actingAs($admin)->withoutVite()->get(route('audit-logs.index'))->assertOk();

        // PS tidak dapat mengakses rayon master, pengelolaan PS, dan log audit khusus admin,
        // tetapi tetap dapat membuat data siswa dan kas.
        $this->actingAs($ps)->withoutVite()->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($ps)->withoutVite()->get(route('ps.index'))->assertForbidden();
        $this->actingAs($ps)->withoutVite()->get(route('students.create'))->assertOk();
        $this->actingAs($ps)->withoutVite()->get(route('kas-rayons.create'))->assertOk();
        $this->actingAs($ps)->withoutVite()->get(route('audit-logs.index'))->assertForbidden();

        // Siswa dapat membuka tampilan baca saja, tetapi dilarang membuat, mengubah,
        // atau membuka halaman khusus admin.
        $this->actingAs($siswa)->withoutVite()->get(route('students.index'))->assertOk();
        $this->actingAs($siswa)->withoutVite()->get(route('kehadirans.index'))->assertOk();
        $this->actingAs($siswa)->withoutVite()->get(route('jadwal-pikets.index'))->assertOk();
        $this->actingAs($siswa)->withoutVite()->get(route('kas-rayons.index'))->assertOk();

        $this->actingAs($siswa)->withoutVite()->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($siswa)->withoutVite()->get(route('students.create'))->assertForbidden();
        $this->actingAs($siswa)->withoutVite()->post(route('kas-rayons.store'), [])->assertForbidden();
        $this->actingAs($siswa)->withoutVite()->get(route('audit-logs.index'))->assertForbidden();
    }
}
