<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Murid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_a_rayon_can_be_updated(): void
    {
        $rayon = Rayon::create(['nama_rayon' => 'Rayon Lama']);

        $this->put(route('rayons.update', $rayon), [
            'nama_rayon' => 'Rayon Baru',
        ])
            ->assertRedirect(route('rayons.index'));

        $this->assertDatabaseHas('rayons', [
            'id' => $rayon->id,
            'nama_rayon' => 'Rayon Baru',
        ]);
    }

    public function test_a_rayon_used_by_a_murid_cannot_be_deleted(): void
    {
        $rayon = Rayon::create(['nama_rayon' => 'Rayon Digunakan']);

        Murid::create([
            'nis' => 12345,
            'nama' => 'Murid Test',
            'rombel' => 'Rombel Test',
            'rayon' => 'Rayon Digunakan',
            'alamat' => 'Alamat Test',
            'no_tlp' => '08123456789',
            'jk' => 'Laki-laki',
        ]);

        $this->delete(route('rayons.destroy', $rayon))
            ->assertRedirect(route('rayons.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rayons', [
            'id' => $rayon->id,
            'nama_rayon' => 'Rayon Digunakan',
        ]);
    }

    public function test_a_rombel_used_by_a_murid_cannot_be_deleted(): void
    {
        $rombel = Rombel::create(['nama_rombel' => 'Rombel Digunakan']);

        Murid::create([
            'nis' => 54321,
            'nama' => 'Murid Rombel Test',
            'rombel' => 'Rombel Digunakan',
            'rayon' => 'Rayon Test',
            'alamat' => 'Alamat Test',
            'no_tlp' => '08123456789',
            'jk' => 'Perempuan',
        ]);

        $this->delete(route('rombels.destroy', $rombel))
            ->assertRedirect(route('rombels.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rombels', [
            'id' => $rombel->id,
            'nama_rombel' => 'Rombel Digunakan',
        ]);
    }

    public function test_login_redirects_to_the_murids_section(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/home');

        $this->get(route('home'))
            ->assertRedirect(route('murids.index'));
    }

    public function test_murids_section_requires_login(): void
    {
        $this->get(route('murids.index'))
            ->assertRedirect(route('login'));
    }

    public function test_murid_rayon_and_rombel_pages_use_the_authenticated_layout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('murids.index'))
            ->assertOk()
            ->assertSee('Logout')
            ->assertSee('Rayon')
            ->assertSee('Rombel')
            ->assertSee(route('murids.create'), false)
            ->assertDontSee('data-bs-toggle="modal"')
            ->assertDontSee('onclick="return confirm');

        $this->get(route('rayons.index'))
            ->assertOk()
            ->assertSee(route('rayons.create'), false)
            ->assertDontSee('data-bs-toggle="modal"');

        $this->get(route('rombels.index'))
            ->assertOk()
            ->assertSee(route('rombels.create'), false)
            ->assertDontSee('data-bs-toggle="modal"');
    }

    public function test_resource_forms_render_as_regular_pages_without_modal_parameters(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('rayons.create'))
            ->assertOk()
            ->assertSee('action="http://localhost/rayons"', false)
            ->assertSee('navbar-expand')
            ->assertDontSee('resourceModal');

        $rayon = Rayon::create(['nama_rayon' => 'Rayon Test']);

        $this->put(route('rayons.update', $rayon), [
            'nama_rayon' => 'Rayon Test Updated',
        ])->assertRedirect(route('rayons.index'));
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->get(route('murids.index'))
            ->assertRedirect(route('login'));
    }
}
