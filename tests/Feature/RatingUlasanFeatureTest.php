<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Pemesanan;
use App\Models\JenisProperti;
use App\Models\RatingUlasan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RatingUlasanFeatureTest extends TestCase
{
    private User $pelanggan;
    private Pemesanan $pemesanan;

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

        $this->pelanggan = $this->buatUser('pelanggan');

        $properti = JenisProperti::create([
            'nama_jenis' => 'Rumah',
            'deskripsi' => 'Properti testing',
            'is_active' => true,
        ]);

        $this->pemesanan = Pemesanan::create([
            'nomor_pemesanan' => 'CC-TEST-001',
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_properti_id' => $properti->id,
            'alamat_pengerjaan' => 'Surabaya',
            'tanggal_jadwal' => now()->toDateString(),
            'jam_mulai' => '09:00',
            'estimasi_selesai' => now()->addHour(),
            'catatan_pelanggan' => 'Pengujian rating',
            'total_tagihan' => 75000,
            'status_pemesanan' => 'Selesai',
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

    private function dataUlasan(): array
    {
        return [
            'rating' => 5,
            'ulasan' => 'Pelayanan bagus dan bersih.',
        ];
    }

    // TEST 1: Guest tidak dapat memberikan ulasan.
    public function test_guest_tidak_bisa_memberikan_ulasan(): void
    {
        $this->get(route(
            'rating-ulasan.create',
            $this->pemesanan
        ))->assertRedirect(route('login'));

        $this->post(route(
            'rating-ulasan.store',
            $this->pemesanan
        ), $this->dataUlasan())
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 2: Admin tidak dapat memberikan ulasan.
    public function test_admin_tidak_bisa_memberikan_ulasan(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertForbidden();

        $this->actingAs($admin)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertForbidden();

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 3: Petugas tidak dapat memberikan ulasan.
    public function test_petugas_tidak_bisa_memberikan_ulasan(): void
    {
        $petugas = $this->buatUser('petugas');

        $this->actingAs($petugas)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertForbidden();

        $this->actingAs($petugas)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertForbidden();

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 4: Pelanggan dapat membuka form ulasan.
    public function test_pelanggan_bisa_membuka_form_ulasan(): void
    {
        $this->actingAs($this->pelanggan)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))
            ->assertOk()
            ->assertSee('Rating dan Ulasan')
            ->assertSee('Kirim Ulasan');
    }

    // TEST 5: Pelanggan dapat menyimpan ulasan.
    public function test_pelanggan_bisa_menyimpan_ulasan(): void
    {
        $this->actingAs($this->pelanggan)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route(
                'pemesanan.show',
                $this->pemesanan
            ));

        $this->assertDatabaseHas('rating_ulasan', [
            'pemesanan_id' => $this->pemesanan->id,
            'rating' => 5,
            'ulasan' => 'Pelayanan bagus dan bersih.',
        ]);
    }

    // TEST 6: Rating harus bernilai 1 sampai 5.
    public function test_rating_harus_valid(): void
    {
        foreach ([0, 6, 2.5, null] as $rating) {
            $this->actingAs($this->pelanggan)
                ->post(route(
                    'rating-ulasan.store',
                    $this->pemesanan
                ), [
                    'rating' => $rating,
                    'ulasan' => 'Testing rating',
                ])
                ->assertSessionHasErrors('rating');
        }

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 7: Ulasan tidak boleh diberikan dua kali.
    public function test_ulasan_tidak_boleh_ganda(): void
    {
        RatingUlasan::create([
            'pemesanan_id' => $this->pemesanan->id,
            'rating' => 5,
            'ulasan' => 'Ulasan pertama',
        ]);

        $this->actingAs($this->pelanggan)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertStatus(409);

        $this->actingAs($this->pelanggan)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertStatus(409);

        $this->assertDatabaseCount('rating_ulasan', 1);
    }

    // TEST 8: Pemesanan yang belum selesai tidak bisa diulas.
    public function test_pemesanan_belum_selesai_tidak_bisa_diulas(): void
    {
        $this->pemesanan->update([
            'status_pemesanan' => 'Menunggu Verifikasi',
        ]);

        $this->actingAs($this->pelanggan)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertForbidden();

        $this->actingAs($this->pelanggan)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertForbidden();

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 9: Pelanggan tidak bisa mengulas pesanan orang lain.
    public function test_pelanggan_tidak_bisa_mengulas_pesanan_orang_lain(): void
    {
        $pelangganLain = $this->buatUser('pelanggan');

        $this->actingAs($pelangganLain)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertForbidden();

        $this->actingAs($pelangganLain)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertForbidden();

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 10: Akun nonaktif tidak bisa memberikan ulasan.
    public function test_pelanggan_nonaktif_tidak_bisa_memberikan_ulasan(): void
    {
        $this->pelanggan->forceFill([
            'is_active' => false,
        ])->save();

        $this->actingAs($this->pelanggan)
            ->get(route(
                'rating-ulasan.create',
                $this->pemesanan
            ))->assertForbidden();

        $this->actingAs($this->pelanggan)
            ->post(route(
                'rating-ulasan.store',
                $this->pemesanan
            ), $this->dataUlasan())
            ->assertForbidden();

        $this->assertDatabaseCount('rating_ulasan', 0);
    }

    // TEST 11: Rating dan ulasan tampil di detail pemesanan.
    public function test_ulasan_tampil_di_detail_pemesanan(): void
    {
        RatingUlasan::create([
            'pemesanan_id' => $this->pemesanan->id,
            'rating' => 5,
            'ulasan' => 'Pelayanan sangat memuaskan.',
        ]);

        $this->actingAs($this->pelanggan)
            ->get(route(
                'pemesanan.show',
                $this->pemesanan
            ))
            ->assertOk()
            ->assertSee('Rating dan Ulasan')
            ->assertSee('5/5')
            ->assertSee('Pelayanan sangat memuaskan.');
    }
}