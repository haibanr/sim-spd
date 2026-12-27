<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\SpdPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_login_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false);
    }

    public function test_applicant_login_redirects_to_the_applicant_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'member@stis.ac.id',
            'password' => 'password',
        ]);

        $this->post(route('login'), [
            'email' => 'member@stis.ac.id',
            'password' => 'password',
            'remember' => '1',
        ])
            ->assertRedirect(route('applicant.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@stis.ac.id',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@stis.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_dashboard_role_middleware_restricts_admin_routes(): void
    {
        $applicant = User::factory()->create(['role' => 'applicant']);

        $this->actingAs($applicant)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'member@stis.ac.id',
            'password' => 'password',
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'member@stis.ac.id',
                'password' => 'incorrect',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_login_rejects_email_outside_stis_domain(): void
    {
        $user = User::factory()->create(['email' => 'member@stis.ac.id']);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'member@example.com',
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNotNull($user->fresh());
    }

    public function test_seeder_does_not_create_shared_default_login_credentials(): void
    {
        $this->seed(SpdPortalSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }
}
