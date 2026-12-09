<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class SeederRbacFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan database utama tidak digunakan.
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);
    }

    private function jalankanSeeder(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    }

    private function ambilUser(string $role): User
    {
        return User::where(
            'email',
            $role . '@cleancare.test'
        )->firstOrFail();
    }

    private function daftarGate(): array
    {
        return [
            'manage-roles',
            'manage-master-data',
            'make-booking',
            'give-review',
            'perform-service',
        ];
    }

    // TEST 1: Seeder membuat tiga role.
    public function test_seeder_membuat_tiga_role(): void
    {
        $this->seed(RoleSeeder::class);

        foreach (['admin', 'pelanggan', 'petugas'] as $role) {
            $this->assertDatabaseHas('roles', [
                'nama_role' => $role,
            ]);
        }

        $this->assertDatabaseCount('roles', 3);
    }

    // TEST 2: Seeder membuat tiga akun aktif.
    public function test_seeder_membuat_tiga_akun(): void
    {
        $this->jalankanSeeder();

        foreach (['admin', 'pelanggan', 'petugas'] as $role) {
            $user = $this->ambilUser($role);

            $this->assertSame(
                $role,
                $user->role->nama_role
            );

            $this->assertTrue($user->is_active);
        }

        $this->assertDatabaseCount('users', 3);
    }

    // TEST 3: Password akun tersimpan dalam bentuk hash.
    public function test_password_akun_tersimpan_dalam_hash(): void
    {
        $this->jalankanSeeder();

        foreach (['admin', 'pelanggan', 'petugas'] as $role) {
            $user = $this->ambilUser($role);

            $this->assertNotSame(
                'CleanCare123!',
                $user->password
            );

            $this->assertTrue(
                Hash::check(
                    'CleanCare123!',
                    $user->password
                )
            );
        }
    }

    // TEST 4: Seeder tidak menghasilkan data ganda.
    public function test_seeder_tidak_menghasilkan_data_ganda(): void
    {
        $this->jalankanSeeder();
        $this->jalankanSeeder();

        $this->assertDatabaseCount('roles', 3);
        $this->assertDatabaseCount('users', 3);
    }

    // TEST 5: Seeder tidak menimpa akun yang sudah ada.
    public function test_seeder_tidak_menimpa_akun_lama(): void
    {
        $this->jalankanSeeder();

        $user = $this->ambilUser('admin');

        $user->forceFill([
            'name' => 'Admin Baru',
            'password' => Hash::make('PasswordBaru123!'),
            'is_active' => false,
        ])->save();

        $this->jalankanSeeder();

        $user->refresh();

        $this->assertSame('Admin Baru', $user->name);

        $this->assertTrue(
            Hash::check(
                'PasswordBaru123!',
                $user->password
            )
        );

        $this->assertFalse($user->is_active);

        $this->assertDatabaseCount('users', 3);
    }

    // TEST 6: Hak akses admin sesuai RBAC.
    public function test_hak_akses_admin(): void
    {
        $this->jalankanSeeder();

        $gate = Gate::forUser(
            $this->ambilUser('admin')
        );

        $this->assertTrue(
            $gate->allows('manage-roles')
        );

        $this->assertTrue(
            $gate->allows('manage-master-data')
        );

        $this->assertFalse(
            $gate->allows('make-booking')
        );

        $this->assertFalse(
            $gate->allows('give-review')
        );

        $this->assertFalse(
            $gate->allows('perform-service')
        );
    }

    // TEST 7: Hak akses pelanggan sesuai RBAC.
    public function test_hak_akses_pelanggan(): void
    {
        $this->jalankanSeeder();

        $gate = Gate::forUser(
            $this->ambilUser('pelanggan')
        );

        $this->assertFalse(
            $gate->allows('manage-roles')
        );

        $this->assertFalse(
            $gate->allows('manage-master-data')
        );

        $this->assertTrue(
            $gate->allows('make-booking')
        );

        $this->assertTrue(
            $gate->allows('give-review')
        );

        $this->assertFalse(
            $gate->allows('perform-service')
        );
    }

    // TEST 8: Hak akses petugas sesuai RBAC.
    public function test_hak_akses_petugas(): void
    {
        $this->jalankanSeeder();

        $gate = Gate::forUser(
            $this->ambilUser('petugas')
        );

        $this->assertFalse(
            $gate->allows('manage-roles')
        );

        $this->assertFalse(
            $gate->allows('manage-master-data')
        );

        $this->assertFalse(
            $gate->allows('make-booking')
        );

        $this->assertFalse(
            $gate->allows('give-review')
        );

        $this->assertTrue(
            $gate->allows('perform-service')
        );
    }

    // TEST 9: Seluruh akun nonaktif ditolak.
    public function test_akun_nonaktif_tidak_memiliki_akses(): void
    {
        $this->jalankanSeeder();

        foreach (['admin', 'pelanggan', 'petugas'] as $role) {
            $user = $this->ambilUser($role);

            $user->forceFill([
                'is_active' => false,
            ])->save();

            foreach ($this->daftarGate() as $gate) {
                $this->assertFalse(
                    Gate::forUser($user)->allows($gate)
                );
            }
        }
    }

    // TEST 10: Akun tanpa role tidak memiliki akses.
    public function test_akun_tanpa_role_tidak_memiliki_akses(): void
    {
        $user = User::factory()->create([
            'role_id' => null,
            'is_active' => true,
        ]);

        foreach ($this->daftarGate() as $gate) {
            $this->assertFalse(
                Gate::forUser($user)->allows($gate)
            );
        }
    }
}