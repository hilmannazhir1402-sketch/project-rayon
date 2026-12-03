<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RayonMasterCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_perform_full_crud_search_and_sort_on_master_rayon(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('rayons.store'), ['nama_rayon' => 'Cicurug 9'])
            ->assertRedirect(route('rayons.index'));

        $rayon = Rayon::query()->where('nama_rayon', 'Cicurug 9')->firstOrFail();

        $this->actingAs($admin)->withoutVite()
            ->get(route('rayons.index', ['search' => 'Cicurug 9', 'sort' => 'nama_rayon', 'direction' => 'asc']))
            ->assertOk()
            ->assertSee('Cicurug 9');

        $this->actingAs($admin)->withoutVite()
            ->get(route('rayons.show', $rayon))
            ->assertOk()
            ->assertSee('Cicurug 9');

        $this->actingAs($admin)
            ->put(route('rayons.update', $rayon), ['nama_rayon' => 'Cicurug 10'])
            ->assertRedirect(route('rayons.index'));

        $this->assertDatabaseHas('rayons', ['id' => $rayon->id, 'nama_rayon' => 'Cicurug 10']);

        $this->actingAs($admin)
            ->delete(route('rayons.destroy', $rayon))
            ->assertRedirect(route('rayons.index'));

        $this->assertDatabaseMissing('rayons', ['id' => $rayon->id]);
    }

    public function test_rayon_with_students_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $rayon = Rayon::factory()->create(['nama_rayon' => 'Tajur 2']);
        Student::factory()->for($rayon)->create();

        $this->actingAs($admin)
            ->delete(route('rayons.destroy', $rayon))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rayons', ['id' => $rayon->id]);
    }
}
