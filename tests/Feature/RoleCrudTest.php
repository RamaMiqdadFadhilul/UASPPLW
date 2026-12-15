<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoleCrudTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan pengujian tidak menggunakan database utama.
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);

        // Membuat role inti untuk pengujian.
        $adminRole = Role::create([
            'nama_role' => 'admin',
            'deskripsi' => 'Administrator sistem',
        ]);

        Role::create([
            'nama_role' => 'pelanggan',
            'deskripsi' => 'Pengguna layanan',
        ]);

        Role::create([
            'nama_role' => 'petugas',
            'deskripsi' => 'Pelaksana pekerjaan',
        ]);

        // Membuat akun admin pengujian.
        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_roles(): void
    {
        $this->actingAs($this->admin)
            ->get(route('roles.index'))
            ->assertOk()
            ->assertSee('Master Role')
            ->assertSee('Admin')
            ->assertSee('Pelanggan')
            ->assertSee('Petugas');
    }

    public function test_admin_can_create_role(): void
    {
        $this->actingAs($this->admin)
            ->get(route('roles.create'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->post(route('roles.store'), [
                'nama_role' => 'Supervisor',
                'deskripsi' => 'Pengawas pekerjaan',
            ])
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'nama_role' => 'supervisor',
            'deskripsi' => 'Pengawas pekerjaan',
        ]);
    }

    public function test_duplicate_role_is_rejected(): void
    {
        Role::create([
            'nama_role' => 'supervisor',
        ]);

        $this->actingAs($this->admin)
            ->post(route('roles.store'), [
                'nama_role' => 'Supervisor',
            ])
            ->assertSessionHasErrors('nama_role');
    }

    public function test_empty_role_name_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('roles.store'), [
                'nama_role' => '',
            ])
            ->assertSessionHasErrors('nama_role');
    }

    public function test_reserved_role_name_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('roles.store'), [
                'nama_role' => 'guest',
            ])
            ->assertSessionHasErrors('nama_role');
    }

    public function test_admin_can_update_additional_role(): void
    {
        $role = Role::create([
            'nama_role' => 'supervisor',
            'deskripsi' => 'Deskripsi lama',
        ]);

        $this->actingAs($this->admin)
            ->get(route('roles.edit', $role))
            ->assertOk();

        $this->actingAs($this->admin)
            ->put(route('roles.update', $role), [
                'nama_role' => 'koordinator',
                'deskripsi' => 'Deskripsi baru',
            ])
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'id_role' => $role->id,
            'nama_role' => 'koordinator',
            'deskripsi' => 'Deskripsi baru',
        ]);
    }

    public function test_admin_can_delete_unused_role(): void
    {
        $role = Role::create([
            'nama_role' => 'supervisor',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('roles.destroy', $role))
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseMissing('roles', [
            'id_role' => $role->id,
        ]);
    }

    public function test_core_role_cannot_be_deleted(): void
    {
        $role = Role::where('nama_role', 'admin')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->delete(route('roles.destroy', $role))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', [
            'id_role' => $role->id,
        ]);
    }

    public function test_core_role_name_cannot_be_changed(): void
    {
        $role = Role::where('nama_role', 'admin')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('roles.update', $role), [
                'nama_role' => 'superadmin',
                'deskripsi' => 'Administrator utama',
            ])
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'id_role' => $role->id,
            'nama_role' => 'admin',
            'deskripsi' => 'Administrator utama',
        ]);
    }

    public function test_role_used_by_user_cannot_be_deleted(): void
    {
        $role = Role::create([
            'nama_role' => 'supervisor',
        ]);

        User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('roles.destroy', $role))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', [
            'id_role' => $role->id,
        ]);
    }

    public function test_non_admin_cannot_access_roles(): void
    {
        $role = Role::where('nama_role', 'pelanggan')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('roles.index'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_roles(): void
    {
        $this->get(route('roles.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_search_role_by_name(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('roles.index', [
                'search' => 'PELANGGAN',
            ]))
            ->assertOk();

        $roles = $response->viewData('roles');

        $this->assertSame(1, $roles->total());

        $this->assertSame(
            'pelanggan',
            $roles->first()->nama_role
        );
    }

    public function test_admin_can_search_role_by_description(): void
    {
        Role::create([
            'nama_role' => 'supervisor',
            'deskripsi' => 'Pengawas operasional',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('roles.index', [
                'search' => 'operasional',
            ]))
            ->assertOk();

        $roles = $response->viewData('roles');

        $this->assertSame(1, $roles->total());

        $this->assertSame(
            'supervisor',
            $roles->first()->nama_role
        );
    }

    public function test_search_returns_empty_result(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('roles.index', [
                'search' => 'role-tidak-tersedia',
            ]))
            ->assertOk()
            ->assertSee('Tidak ada role yang sesuai');

        $roles = $response->viewData('roles');

        $this->assertSame(0, $roles->total());
    }

    public function test_role_search_supports_pagination(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Role::create([
                'nama_role' => 'operasional-' . $i,
                'deskripsi' => 'Role operasional',
            ]);
        }

        $response = $this->actingAs($this->admin)
            ->get(route('roles.index', [
                'search' => 'operasional',
            ]))
            ->assertOk();

        $roles = $response->viewData('roles');

        $this->assertSame(12, $roles->total());
        $this->assertSame(10, $roles->perPage());
        $this->assertCount(10, $roles->items());

        $this->assertStringContainsString(
            'search=operasional',
            $roles->nextPageUrl()
        );

        $secondPage = $this->actingAs($this->admin)
            ->get(route('roles.index', [
                'search' => 'operasional',
                'page' => 2,
            ]))
            ->assertOk()
            ->viewData('roles');

        $this->assertSame(2, $secondPage->currentPage());
        $this->assertCount(2, $secondPage->items());
    }

    public function test_inactive_admin_cannot_access_roles(): void
    {
        $this->admin->forceFill([
            'is_active' => false,
        ])->save();

        $this->actingAs($this->admin)
            ->get(route('roles.index'))
            ->assertForbidden();
    }

    public function test_user_without_role_cannot_access_roles(): void
    {
        $user = User::factory()->create([
            'role_id' => null,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('roles.index'))
            ->assertForbidden();
    }
}