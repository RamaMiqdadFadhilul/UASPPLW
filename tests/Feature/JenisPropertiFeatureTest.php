<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\JenisProperti;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JenisPropertiFeatureTest extends TestCase
{
    private User $admin;
    private JenisProperti $properti;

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

        $this->admin = $this->buatUser('admin');

        $this->properti = JenisProperti::create([
            'nama_jenis' => 'Rumah',
            'deskripsi' => 'Rumah tinggal',
            'is_active' => true,
        ]);
    }

    private function buatUser(
        string $namaRole,
        bool $aktif = true
    ): User {
        $role = Role::firstOrCreate([
            'nama_role' => $namaRole,
        ]);

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => $aktif,
        ]);
    }

    private function dataProperti(): array
    {
        return [
            'nama_jenis' => 'Apartemen',
            'deskripsi' => 'Hunian apartemen',
        ];
    }

    private function cekAksesDitolak(): void
    {
        $this->get(route('jenis-properti.index'))
            ->assertForbidden();

        $this->get(route('jenis-properti.create'))
            ->assertForbidden();

        $this->post(
            route('jenis-properti.store'),
            $this->dataProperti()
        )->assertForbidden();

        $this->get(route(
            'jenis-properti.edit',
            $this->properti
        ))->assertForbidden();

        $this->put(route(
            'jenis-properti.update',
            $this->properti
        ), [
            'nama_jenis' => 'Apartemen',
            'is_active' => true,
        ])->assertForbidden();

        $this->delete(route(
            'jenis-properti.destroy',
            $this->properti
        ))->assertForbidden();

        $this->assertDatabaseCount('jenis_properti', 1);

        $this->assertDatabaseHas('jenis_properti', [
            'id_jenis_properti' => $this->properti->id,
            'nama_jenis' => 'Rumah',
            'is_active' => true,
        ]);
    }

    // TEST 1: Guest tidak bisa mengakses master data.
    public function test_guest_tidak_bisa_mengakses_properti(): void
    {
        $this->get(route('jenis-properti.index'))
            ->assertRedirect(route('login'));

        $this->post(
            route('jenis-properti.store'),
            $this->dataProperti()
        )->assertRedirect(route('login'));

        $this->assertDatabaseCount('jenis_properti', 1);
    }

    // TEST 2: Pelanggan tidak memiliki hak akses.
    public function test_pelanggan_tidak_bisa_mengelola_properti(): void
    {
        $this->actingAs(
            $this->buatUser('pelanggan')
        );

        $this->cekAksesDitolak();
    }

    // TEST 3: Petugas tidak memiliki hak akses.
    public function test_petugas_tidak_bisa_mengelola_properti(): void
    {
        $this->actingAs(
            $this->buatUser('petugas')
        );

        $this->cekAksesDitolak();
    }

    // TEST 4: Admin nonaktif tidak memiliki hak akses.
    public function test_admin_nonaktif_tidak_bisa_mengelola_properti(): void
    {
        $this->actingAs(
            $this->buatUser('admin', false)
        );

        $this->cekAksesDitolak();
    }

    // TEST 5: Admin dapat melihat daftar properti.
    public function test_admin_bisa_melihat_daftar_properti(): void
    {
        $this->actingAs($this->admin)
            ->get(route('jenis-properti.index'))
            ->assertOk()
            ->assertSee('Rumah')
            ->assertSee('Rumah tinggal');
    }

    // TEST 6: Admin dapat membuka form tambah.
    public function test_admin_bisa_membuka_form_tambah(): void
    {
        $this->actingAs($this->admin)
            ->get(route('jenis-properti.create'))
            ->assertOk()
            ->assertSee('Tambah Jenis Properti');
    }

    // TEST 7: Admin dapat menambah jenis properti.
    public function test_admin_bisa_menambah_properti(): void
    {
        $this->actingAs($this->admin)
            ->post(
                route('jenis-properti.store'),
                $this->dataProperti()
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route('jenis-properti.index')
            );

        $this->assertDatabaseHas('jenis_properti', [
            'nama_jenis' => 'Apartemen',
            'deskripsi' => 'Hunian apartemen',
            'is_active' => true,
        ]);

        $this->assertDatabaseCount('jenis_properti', 2);
    }

    // TEST 8: Nama properti wajib diisi.
    public function test_nama_properti_wajib_diisi(): void
    {
        $this->actingAs($this->admin)
            ->post(route('jenis-properti.store'), [
                'nama_jenis' => '',
                'deskripsi' => 'Testing',
            ])
            ->assertSessionHasErrors('nama_jenis');

        $this->assertDatabaseCount('jenis_properti', 1);
    }

    // TEST 9: Nama properti maksimal 100 karakter.
    public function test_nama_properti_maksimal_100_karakter(): void
    {
        $this->actingAs($this->admin)
            ->post(route('jenis-properti.store'), [
                'nama_jenis' => str_repeat('A', 101),
            ])
            ->assertSessionHasErrors('nama_jenis');

        $this->assertDatabaseCount('jenis_properti', 1);
    }

    // TEST 10: Admin dapat membuka form edit.
    public function test_admin_bisa_membuka_form_edit(): void
    {
        $this->actingAs($this->admin)
            ->get(route(
                'jenis-properti.edit',
                $this->properti
            ))
            ->assertOk()
            ->assertSee('Rumah');
    }

    // TEST 11: Admin dapat mengubah properti.
    public function test_admin_bisa_mengubah_properti(): void
    {
        $this->actingAs($this->admin)
            ->put(route(
                'jenis-properti.update',
                $this->properti
            ), [
                'nama_jenis' => 'Ruko',
                'deskripsi' => 'Rumah toko',
                'is_active' => true,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route('jenis-properti.index')
            );

        $this->assertDatabaseHas('jenis_properti', [
            'id_jenis_properti' => $this->properti->id,
            'nama_jenis' => 'Ruko',
            'deskripsi' => 'Rumah toko',
            'is_active' => true,
        ]);
    }

    // TEST 12: Admin dapat menonaktifkan properti.
    public function test_admin_bisa_menonaktifkan_properti(): void
    {
        $this->actingAs($this->admin)
            ->delete(route(
                'jenis-properti.destroy',
                $this->properti
            ))
            ->assertRedirect(
                route('jenis-properti.index')
            );

        $this->assertDatabaseHas('jenis_properti', [
            'id_jenis_properti' => $this->properti->id,
            'is_active' => false,
        ]);

        $this->assertDatabaseCount('jenis_properti', 1);
    }

    // TEST 13: Admin dapat mengaktifkan kembali properti.
    public function test_admin_bisa_mengaktifkan_kembali_properti(): void
    {
        $this->properti->update([
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)
            ->put(route(
                'jenis-properti.update',
                $this->properti
            ), [
                'nama_jenis' => 'Rumah',
                'deskripsi' => 'Rumah tinggal',
                'is_active' => true,
            ])
            ->assertRedirect(
                route('jenis-properti.index')
            );

        $this->assertDatabaseHas('jenis_properti', [
            'id_jenis_properti' => $this->properti->id,
            'is_active' => true,
        ]);
    }
}