<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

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

        // Admin can access master rayons, ps, and audit logs.
        $this->actingAs($admin)->withoutVite()->get(route('rayons.index'))->assertOk();
        $this->actingAs($admin)->withoutVite()->get(route('ps.index'))->assertOk();
        $this->actingAs($admin)->withoutVite()->get(route('audit-logs.index'))->assertOk();

        // PS cannot access admin-only master rayons, ps management, and audit logs, but can access student/kas create.
        $this->actingAs($ps)->withoutVite()->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($ps)->withoutVite()->get(route('ps.index'))->assertForbidden();
        $this->actingAs($ps)->withoutVite()->get(route('students.create'))->assertOk();
        $this->actingAs($ps)->withoutVite()->get(route('kas-rayons.create'))->assertOk();
        $this->actingAs($ps)->withoutVite()->get(route('audit-logs.index'))->assertForbidden();

        // Siswa can access read-only views, but is forbidden from creating/modifying or viewing admin pages.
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
