<?php

namespace Tests\Feature;

use App\Models\Pemesanan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PemesananFeatureTest extends TestCase
{
    private User $pelanggan;

    private int $pelangganId;
    private int $jenisPropertiId;
    private int $areaLayananId;
    private int $layananId;
    private int $layananKeduaId;

    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan database PostgreSQL utama tidak digunakan.
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);

        $this->createDependencyTables();
        $this->runDraftMigrations();
        $this->prepareTestData();
    }

    private function createDependencyTables(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users');

            $table->string('nama_lengkap');
            $table->string('no_telepon');
            $table->text('alamat');
            $table->timestamps();
        });

        Schema::create('jenis_properti', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis', 100);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('area_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_area');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Mengikuti struktur Master Layanan milik Zavi.
        Schema::create('layanan', function (Blueprint $table) {
            $table->id('id_layanan');

            $table->foreignId('id_kategori')
                ->constrained('kategori_layanan', 'id_kategori');

            $table->string('nama_layanan', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_satuan', 12, 2);
            $table->string('satuan_harga', 20);
            $table->unsignedInteger('estimasi_durasi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('id_kategori');
        });

        Schema::create(
            'layanan_jenis_properti',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('layanan_id')
                    ->constrained('layanan', 'id_layanan');

                $table->foreignId('jenis_properti_id')
                    ->constrained('jenis_properti');

                $table->unique([
                    'layanan_id',
                    'jenis_properti_id',
                ]);

                $table->timestamps();
            }
        );
    }

    private function runDraftMigrations(): void
    {
        $files = [
            '01_create_pemesanan_table.php',
            '02_create_detail_pemesanan_table.php',
            '03_create_riwayat_status_pemesanan_table.php',
        ];

        foreach ($files as $file) {
            $migration = require database_path(
                'migration-drafts/' . $file
            );

            $migration->up();
        }
    }

    private function prepareTestData(): void
    {
        $role = Role::create([
            'nama_role' => 'pelanggan',
            'deskripsi' => 'Pelanggan CleanCare',
        ]);

        $this->pelanggan = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->pelangganId = DB::table('pelanggan')
            ->insertGetId([
                'user_id' => $this->pelanggan->id,
                'nama_lengkap' => 'Pelanggan Testing',
                'no_telepon' => '081234567890',
                'alamat' => 'Alamat Testing',
            ]);

        $this->jenisPropertiId = DB::table('jenis_properti')
            ->insertGetId([
                'nama_jenis' => 'Rumah',
                'is_active' => true,
            ]);

        $this->areaLayananId = DB::table('area_layanan')
            ->insertGetId([
                'nama_area' => 'Surabaya',
                'is_active' => true,
            ]);

        // Menggunakan tabel kategori dari migration asli.
        $kategoriId = DB::table('kategori_layanan')
            ->insertGetId([
                'nama_kategori' => 'Cleaning Service',
                'deskripsi' => 'Kategori layanan testing',
                'is_active' => true,
            ], 'id_kategori');

        // Data layanan mengikuti struktur database Zavi.
        $this->layananId = DB::table('layanan')
            ->insertGetId([
                'id_kategori' => $kategoriId,
                'nama_layanan' => 'General Cleaning',
                'harga_satuan' => 150000,
                'satuan_harga' => 'per unit',
                'estimasi_durasi' => 60,
                'is_active' => true,
            ], 'id_layanan');

        $this->layananKeduaId = DB::table('layanan')
            ->insertGetId([
                'id_kategori' => $kategoriId,
                'nama_layanan' => 'Deep Cleaning',
                'harga_satuan' => 250000,
                'satuan_harga' => 'per unit',
                'estimasi_durasi' => 120,
                'is_active' => true,
            ], 'id_layanan');

        DB::table('layanan_jenis_properti')->insert([
            [
                'layanan_id' => $this->layananId,
                'jenis_properti_id' => $this->jenisPropertiId,
            ],
            [
                'layanan_id' => $this->layananKeduaId,
                'jenis_properti_id' => $this->jenisPropertiId,
            ],
        ]);
    }

    private function validPayload(): array
    {
        return [
            'jenis_properti_id' => $this->jenisPropertiId,
            'area_layanan_id' => $this->areaLayananId,
            'alamat_pengerjaan' => 'Jl. Testing Surabaya',
            'tanggal_jadwal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '08:00',
            'catatan_pelanggan' => 'Mohon datang tepat waktu',

            'layanan' => [
                [
                    'layanan_id' => $this->layananId,
                    'kuantitas' => 2,
                ],
                [
                    'layanan_id' => $this->layananKeduaId,
                    'kuantitas' => 1,
                ],
            ],
        ];
    }

    // TEST 1: Guest tidak dapat mengakses pemesanan.
    public function test_guest_cannot_access_booking(): void
    {
        $this->get(route('pemesanan.index'))
            ->assertRedirect(route('login'));

        $this->get(route('pemesanan.create'))
            ->assertRedirect(route('login'));

        $this->post(
            route('pemesanan.store'),
            $this->validPayload()
        )->assertRedirect(route('login'));

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 2: Admin tidak dapat membuat pemesanan.
    public function test_admin_cannot_create_booking(): void
    {
        $role = Role::create([
            'nama_role' => 'admin',
        ]);

        $admin = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('pemesanan.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertForbidden();

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 3: Pelanggan dapat membuka form pemesanan.
    public function test_customer_can_view_booking_form(): void
    {
        $this->actingAs($this->pelanggan)
            ->get(route('pemesanan.create'))
            ->assertOk()
            ->assertSee('Buat Pemesanan')
            ->assertSee('General Cleaning')
            ->assertSee('Deep Cleaning');
    }

    // TEST 4: Pelanggan dapat memesan beberapa layanan.
    public function test_customer_can_create_multiple_service_booking(): void
    {
        $payload = $this->validPayload();

        $response = $this->actingAs($this->pelanggan)
            ->post(route('pemesanan.store'), $payload)
            ->assertSessionHasNoErrors();

        $pemesanan = Pemesanan::firstOrFail();

        $response->assertRedirect(
            route('pemesanan.show', $pemesanan)
        );

        $this->assertDatabaseHas('pemesanan', [
            'id' => $pemesanan->id,
            'pelanggan_id' => $this->pelangganId,
            'total_tagihan' => 550000,
            'status_pemesanan' => 'Menunggu Verifikasi',
        ]);

        $this->assertDatabaseHas('detail_pemesanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_id' => $this->layananId,
            'harga_satuan' => 150000,
            'kuantitas' => 2,
            'estimasi_durasi_menit' => 60,
            'subtotal' => 300000,
        ]);

        $this->assertDatabaseHas('detail_pemesanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_id' => $this->layananKeduaId,
            'harga_satuan' => 250000,
            'kuantitas' => 1,
            'estimasi_durasi_menit' => 120,
            'subtotal' => 250000,
        ]);

        $this->assertDatabaseCount('pemesanan', 1);
        $this->assertDatabaseCount('detail_pemesanan', 2);

        $this->assertDatabaseHas('riwayat_status_pemesanan', [
            'pemesanan_id' => $pemesanan->id,
            'status_sebelumnya' => null,
            'status_baru' => 'Menunggu Verifikasi',
            'diubah_oleh' => $this->pelanggan->id,
        ]);

        $this->assertDatabaseCount(
            'riwayat_status_pemesanan',
            1
        );

        $this->assertStringStartsWith(
            'CC-',
            $pemesanan->nomor_pemesanan
        );

        $this->assertSame(
            $payload['tanggal_jadwal'] . ' 12:00:00',
            $pemesanan->estimasi_selesai->format('Y-m-d H:i:s')
        );
    }

    // TEST 5: Pemesanan wajib memiliki minimal satu layanan.
    public function test_booking_requires_at_least_one_service(): void
    {
        $payload = $this->validPayload();
        $payload['layanan'] = [];

        $this->actingAs($this->pelanggan)
            ->from(route('pemesanan.create'))
            ->post(route('pemesanan.store'), $payload)
            ->assertSessionHasErrors('layanan');

        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('detail_pemesanan', 0);
    }

    // TEST 6: Kuantitas tidak valid ditolak.
    public function test_invalid_quantity_is_rejected(): void
    {
        $payload = $this->validPayload();
        $payload['layanan'][0]['kuantitas'] = 0;

        $this->actingAs($this->pelanggan)
            ->post(route('pemesanan.store'), $payload)
            ->assertSessionHasErrors('layanan.0.kuantitas');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 7: Layanan nonaktif tidak dapat dipesan.
    public function test_inactive_service_cannot_be_ordered(): void
    {
        DB::table('layanan')
            ->where('id_layanan', $this->layananId)
            ->update([
                'is_active' => false,
            ]);

        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasErrors('layanan.0.layanan_id');

        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('detail_pemesanan', 0);
    }

    // TEST 8: Jenis properti tidak kompatibel ditolak.
    public function test_incompatible_property_is_rejected(): void
    {
        DB::table('layanan_jenis_properti')
            ->where('layanan_id', $this->layananId)
            ->delete();

        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasErrors('layanan.0.layanan_id');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 9: Jadwal masa lalu ditolak.
    public function test_past_schedule_is_rejected(): void
    {
        $payload = $this->validPayload();

        $payload['tanggal_jadwal'] =
            now()->subDay()->toDateString();

        $this->actingAs($this->pelanggan)
            ->post(route('pemesanan.store'), $payload)
            ->assertSessionHasErrors('tanggal_jadwal');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 10: Pelanggan hanya dapat mengakses pesanannya.
    public function test_customer_can_only_access_own_booking(): void
    {
        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasNoErrors();

        $pemesanan = Pemesanan::firstOrFail();

        // Pemilik dapat melihat riwayat pemesanan.
        $this->actingAs($this->pelanggan)
            ->get(route('pemesanan.index'))
            ->assertOk()
            ->assertSee($pemesanan->nomor_pemesanan);

        // Pemilik dapat melihat detail pemesanan.
        $this->actingAs($this->pelanggan)
            ->get(route('pemesanan.show', $pemesanan))
            ->assertOk()
            ->assertSee($pemesanan->nomor_pemesanan);

        $pelangganLain = User::factory()->create([
            'role_id' => $this->pelanggan->role_id,
            'is_active' => true,
        ]);

        DB::table('pelanggan')->insert([
            'user_id' => $pelangganLain->id,
            'nama_lengkap' => 'Pelanggan Lain',
            'no_telepon' => '081234567891',
            'alamat' => 'Alamat Pelanggan Lain',
        ]);

        // Pesanan tidak muncul di riwayat pelanggan lain.
        $this->actingAs($pelangganLain)
            ->get(route('pemesanan.index'))
            ->assertOk()
            ->assertDontSee($pemesanan->nomor_pemesanan);

        // Pelanggan lain tidak boleh membuka detail.
        $this->actingAs($pelangganLain)
            ->get(route('pemesanan.show', $pemesanan))
            ->assertForbidden();
    }

    // TEST 11: Snapshot harga dan durasi dipertahankan.
    public function test_booking_preserves_service_price_snapshot(): void
    {
        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasNoErrors();

        $pemesanan = Pemesanan::firstOrFail();

        // Perubahan harga dan durasi pada master layanan.
        DB::table('layanan')
            ->where('id_layanan', $this->layananId)
            ->update([
                'harga_satuan' => 200000,
                'estimasi_durasi' => 90,
            ]);

        // Snapshot detail pemesanan harus tetap sama.
        $this->assertDatabaseHas('detail_pemesanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_id' => $this->layananId,
            'harga_satuan' => 150000,
            'estimasi_durasi_menit' => 60,
            'subtotal' => 300000,
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $pemesanan->id,
            'total_tagihan' => 550000,
        ]);
    }

    // TEST 12: Pelanggan tidak dapat memanipulasi harga.
    public function test_customer_cannot_manipulate_booking_price(): void
    {
        $payload = $this->validPayload();

        $payload['total_tagihan'] = 1000;
        $payload['status_pemesanan'] = 'Selesai';
        $payload['pelanggan_id'] = 999999;

        $payload['layanan'][0]['harga_satuan'] = 500;
        $payload['layanan'][0]['subtotal'] = 1000;
        $payload['layanan'][0]['estimasi_durasi_menit'] = 1;

        $this->actingAs($this->pelanggan)
            ->post(route('pemesanan.store'), $payload)
            ->assertSessionHasNoErrors();

        $pemesanan = Pemesanan::firstOrFail();

        $this->assertDatabaseHas('pemesanan', [
            'id' => $pemesanan->id,
            'pelanggan_id' => $this->pelangganId,
            'total_tagihan' => 550000,
            'status_pemesanan' => 'Menunggu Verifikasi',
        ]);

        $this->assertDatabaseHas('detail_pemesanan', [
            'pemesanan_id' => $pemesanan->id,
            'layanan_id' => $this->layananId,
            'harga_satuan' => 150000,
            'estimasi_durasi_menit' => 60,
            'subtotal' => 300000,
        ]);
    }

    // TEST 13: Transaksi dibatalkan jika penyimpanan gagal.
    public function test_booking_is_rolled_back_when_history_fails(): void
    {
        DB::unprepared("
            CREATE TRIGGER test_history_failure
            BEFORE INSERT ON riwayat_status_pemesanan
            BEGIN
                SELECT RAISE(
                    ABORT,
                    'Simulated history failure'
                );
            END;
        ");

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($this->pelanggan)
                ->post(
                    route('pemesanan.store'),
                    $this->validPayload()
                );

            $this->fail(
                'Transaksi seharusnya mengalami kegagalan.'
            );

        } catch (QueryException $exception) {
            $this->assertStringContainsString(
                'Simulated history failure',
                $exception->getMessage()
            );

        } finally {
            DB::unprepared(
                'DROP TRIGGER IF EXISTS test_history_failure'
            );
        }

        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('detail_pemesanan', 0);

        $this->assertDatabaseCount(
            'riwayat_status_pemesanan',
            0
        );
    }

    // TEST 14: Pelanggan nonaktif tidak dapat memesan.
    public function test_inactive_customer_cannot_create_booking(): void
    {
        $this->pelanggan->forceFill([
            'is_active' => false,
        ])->save();

        $this->actingAs($this->pelanggan)
            ->get(route('pemesanan.create'))
            ->assertForbidden();

        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertForbidden();

        $this->assertDatabaseCount('pemesanan', 0);
    }

    // TEST 15: Nomor setiap pemesanan harus unik.
    public function test_booking_number_is_unique(): void
    {
        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasNoErrors();

        $this->actingAs($this->pelanggan)
            ->post(
                route('pemesanan.store'),
                $this->validPayload()
            )
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('pemesanan', 2);

        $nomorPemesanan = Pemesanan::pluck(
            'nomor_pemesanan'
        );

        $this->assertCount(
            2,
            $nomorPemesanan->unique()
        );
    }
}