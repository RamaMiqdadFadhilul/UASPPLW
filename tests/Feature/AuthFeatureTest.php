<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan database utama tidak digunakan.
        $this->assertSame('testing', app()->environment());

        $this->assertSame(
            'sqlite',
            config('database.default')
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);
    }

    private function createUser(
        string $roleName,
        bool $active = true
    ): User {
        $role = Role::firstOrCreate([
            'nama_role' => $roleName,
        ]);

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => $active,
            'password' => Hash::make('password-testing'),
        ]);
    }

    public function test_guest_can_view_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('CleanCare');
    }

    public function test_admin_can_login(): void
    {
        $user = $this->createUser('admin');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-testing',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_can_login(): void
    {
        $user = $this->createUser('pelanggan');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-testing',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_worker_can_login(): void
    {
        $user = $this->createUser('petugas');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-testing',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_password_is_rejected(): void
    {
        $user = $this->createUser('admin');

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->createUser('admin', false);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-testing',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invalid_role_cannot_login(): void
    {
        $user = $this->createUser('supervisor');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-testing',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [])
            ->assertSessionHasErrors([
                'email',
                'password',
            ]);

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->createUser('admin');

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_dashboard(): void
    {
        $user = $this->createUser('admin');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard');
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $user = $this->createUser('pelanggan');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_worker_cannot_access_admin_dashboard(): void
    {
        $user = $this->createUser('petugas');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_inactive_user_cannot_access_dashboard(): void
    {
        $user = $this->createUser('admin', false);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = $this->createUser('admin');

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $user->email,
                    'password' => 'password-salah',
                ])
                ->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertStatus(429);
    }

    public function test_user_without_role_cannot_login(): void
    {
        $user = User::factory()->create([
            'role_id' => null,
            'is_active' => true,
            'password' => Hash::make('password-testing'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-testing',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}