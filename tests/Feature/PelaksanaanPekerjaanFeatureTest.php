<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PelaksanaanPekerjaanFeatureTest extends TestCase
{
    private User $petugas;

    private int $petugasId;

    private int $pemesananId;

    private int $penugasanId;

    protected function setUp(): void
    {
        parent::setUp();

        // Melindungi database PostgreSQL utama.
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

        Storage::fake('local');

        $this->createDependencyTables();

        $migration = require database_path(
            'migration-drafts/04_create_dokumentasi_pekerjaan_table.php'
        );

        $migration->up();

        $this->petugas = $this->createUser('petugas');

        $this->petugasId = $this->createPetugasProfile(
            $this->petugas
        );

        $this->pemesananId = $this->createPemesanan();

        $this->penugasanId = $this->createPenugasan(
            $this->pemesananId,
            $this->petugasId
        );
    }

    // ==========================================
    // SIMULASI TABEL DEPENDENSI
    // ==========================================

    private function createDependencyTables(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users');
            $table->string('nama_lengkap');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pemesanan')->unique();
            $table->date('tanggal_jadwal');
            $table->time('jam_mulai');
            $table->time('estimasi_selesai');
            $table->text('alamat_pengerjaan');
            $table->text('catatan_pelanggan')->nullable();
            $table->decimal('total_tagihan', 15, 2);
            $table->string('status_pemesanan');
            $table->timestamps();
        });

        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan');

            $table->foreignId('petugas_id')
                ->constrained('petugas');

            $table->foreignId('admin_id')
                ->constrained('users');

            $table->string('status_penugasan');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('waktu_penugasan')->nullable();
            $table->timestamp('waktu_respons')->nullable();
            $table->timestamps();
        });

        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penugasan_id')
                ->unique()
                ->constrained('penugasan');

            $table->string('status_pekerjaan');
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan');

            $table->string('jenis_pembayaran');
            $table->decimal('nominal', 15, 2);
            $table->string('status_pembayaran');
            $table->timestamps();
        });

        Schema::create(
            'riwayat_status_pemesanan',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('pemesanan_id')
                    ->constrained('pemesanan');

                $table->string('status_sebelumnya')->nullable();
                $table->string('status_baru');

                $table->foreignId('diubah_oleh')
                    ->constrained('users');

                $table->text('keterangan')->nullable();
                $table->timestamps();
            }
        );
    }

    // ==========================================
    // HELPER DATA PENGUJIAN
    // ==========================================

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
        ]);
    }

    private function createPetugasProfile(User $user): int
    {
        return DB::table('petugas')->insertGetId([
            'user_id' => $user->id,
            'nama_lengkap' => $user->name,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createPemesanan(): int
    {
        $id = DB::table('pemesanan')->insertGetId([
            'nomor_pemesanan' => 'CC-'.Str::ulid(),
            'tanggal_jadwal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00:00',
            'estimasi_selesai' => '12:00:00',
            'alamat_pengerjaan' => 'Surabaya',
            'catatan_pelanggan' => 'Bersihkan seluruh ruangan.',
            'total_tagihan' => 500000,
            'status_pemesanan' => 'Siap Dikerjakan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pembayaran')->insert([
            'pemesanan_id' => $id,
            'jenis_pembayaran' => 'DP',
            'nominal' => 250000,
            'status_pembayaran' => 'Lunas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function createPenugasan(
        int $pemesananId,
        int $petugasId
    ): int {
        $admin = $this->createUser('admin');

        $id = DB::table('penugasan')->insertGetId([
            'pemesanan_id' => $pemesananId,
            'petugas_id' => $petugasId,
            'admin_id' => $admin->id,
            'status_penugasan' => 'Menunggu Konfirmasi',
            'waktu_penugasan' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pekerjaan')->insert([
            'penugasan_id' => $id,
            'status_pekerjaan' => 'Menunggu Pengerjaan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function pekerjaanId(): int
    {
        return (int) DB::table('pekerjaan')
            ->where('penugasan_id', $this->penugasanId)
            ->value('id');
    }

    private function detailUrl(): string
    {
        return route(
            'petugas.pekerjaan.show',
            $this->penugasanId
        );
    }

    private function actionUrl(string $action): string
    {
        return route(
            'petugas.pekerjaan.'.$action,
            $this->penugasanId
        );
    }

    private function updateStatuses(
        string $penugasan,
        string $pekerjaan,
        string $pemesanan
    ): void {
        DB::table('penugasan')
            ->where('id', $this->penugasanId)
            ->update([
                'status_penugasan' => $penugasan,
            ]);

        DB::table('pekerjaan')
            ->where('id', $this->pekerjaanId())
            ->update([
                'status_pekerjaan' => $pekerjaan,
            ]);

        DB::table('pemesanan')
            ->where('id', $this->pemesananId)
            ->update([
                'status_pemesanan' => $pemesanan,
            ]);
    }

    private function prepareAccepted(): void
    {
        $this->updateStatuses(
            'Diterima',
            'Menunggu Pengerjaan',
            'Siap Dikerjakan'
        );
    }

    private function prepareDeparted(): void
    {
        $this->updateStatuses(
            'Dalam Pengerjaan',
            'Menuju Lokasi',
            'Dalam Pengerjaan'
        );
    }

    private function prepareInProgress(): void
    {
        $this->updateStatuses(
            'Dalam Pengerjaan',
            'Dalam Pengerjaan',
            'Dalam Pengerjaan'
        );

        DB::table('pekerjaan')
            ->where('id', $this->pekerjaanId())
            ->update([
                'waktu_mulai' => now(),
            ]);

        $this->createBeforePhoto();
    }

    private function createBeforePhoto(): int
    {
        $path = Storage::disk('local')->putFile(
            'dokumentasi-pekerjaan',
            UploadedFile::fake()->image('sebelum.jpg')
        );

        return DB::table('dokumentasi_pekerjaan')
            ->insertGetId([
                'pekerjaan_id' => $this->pekerjaanId(),
                'jenis_foto' => 'sebelum',
                'path_foto' => $path,
                'keterangan' => 'Kondisi awal.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    private function finishPayload(): array
    {
        return [
            'foto' => UploadedFile::fake()
                ->image('sesudah.jpg', 800, 600),
            'keterangan' => 'Kondisi akhir.',
            'catatan_petugas' => 'Pekerjaan selesai dengan baik.',
        ];
    }

    // ==========================================
    // 1-6: AUTHORIZATION DAN OWNERSHIP
    // ==========================================

    public function test_guest_cannot_access_t4(): void
    {
        $this->get(route('petugas.pekerjaan.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_and_customer_cannot_access_t4(): void
    {
        foreach (['admin', 'pelanggan'] as $role) {
            $user = $this->createUser($role);

            $this->actingAs($user)
                ->get(route('petugas.pekerjaan.index'))
                ->assertForbidden();
        }
    }

    public function test_worker_only_sees_own_assignments(): void
    {
        $otherUser = $this->createUser('petugas');

        $otherProfile = $this->createPetugasProfile(
            $otherUser
        );

        $otherOrder = $this->createPemesanan();

        $this->createPenugasan(
            $otherOrder,
            $otherProfile
        );

        $ownNumber = DB::table('pemesanan')
            ->where('id', $this->pemesananId)
            ->value('nomor_pemesanan');

        $otherNumber = DB::table('pemesanan')
            ->where('id', $otherOrder)
            ->value('nomor_pemesanan');

        $this->actingAs($this->petugas)
            ->get(route('petugas.pekerjaan.index'))
            ->assertOk()
            ->assertSee($ownNumber)
            ->assertDontSee($otherNumber);
    }

    public function test_worker_can_view_own_assignment(): void
    {
        $this->actingAs($this->petugas)
            ->get($this->detailUrl())
            ->assertOk()
            ->assertViewIs('petugas.pekerjaan.show')
            ->assertSee('Terima Penugasan');
    }

    public function test_worker_cannot_access_other_assignment(): void
    {
        $otherUser = $this->createUser('petugas');

        $this->createPetugasProfile($otherUser);

        $this->actingAs($otherUser)
            ->get($this->detailUrl())
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->post($this->actionUrl('respond'), [
                'status' => 'Diterima',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Menunggu Konfirmasi',
        ]);
    }

    public function test_inactive_worker_profile_is_rejected(): void
    {
        DB::table('petugas')
            ->where('id', $this->petugasId)
            ->update(['is_active' => false]);

        $this->actingAs($this->petugas)
            ->get(route('petugas.pekerjaan.index'))
            ->assertForbidden();
    }

    // ==========================================
    // 7-10: RESPONS PENUGASAN
    // ==========================================

    public function test_worker_can_accept_assignment(): void
    {
        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('respond'), [
                'status' => 'Diterima',
            ])
            ->assertRedirect($this->detailUrl())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Diterima',
        ]);

        $this->assertNotNull(
            DB::table('penugasan')
                ->where('id', $this->penugasanId)
                ->value('waktu_respons')
        );
    }

    public function test_rejection_requires_reason(): void
    {
        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('respond'), [
                'status' => 'Ditolak',
            ])
            ->assertSessionHasErrors('alasan_penolakan');

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Menunggu Konfirmasi',
        ]);
    }

    public function test_worker_can_reject_with_reason(): void
    {
        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('respond'), [
                'status' => 'Ditolak',
                'alasan_penolakan' => 'Jadwal tidak memungkinkan.',
            ])
            ->assertRedirect($this->detailUrl())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Ditolak',
            'alasan_penolakan' => 'Jadwal tidak memungkinkan.',
        ]);
    }

    public function test_worker_cannot_respond_twice(): void
    {
        $this->prepareAccepted();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('respond'), [
                'status' => 'Ditolak',
                'alasan_penolakan' => 'Berubah pikiran.',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Diterima',
        ]);
    }

    // ==========================================
    // 11-13: MENUJU LOKASI
    // ==========================================

    public function test_worker_cannot_depart_before_accepting(): void
    {
        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('depart'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Menunggu Pengerjaan',
        ]);
    }

    public function test_worker_cannot_depart_without_paid_dp(): void
    {
        $this->prepareAccepted();

        DB::table('pembayaran')
            ->where('pemesanan_id', $this->pemesananId)
            ->update([
                'status_pembayaran' => 'Menunggu Verifikasi',
            ]);

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('depart'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Menunggu Pengerjaan',
        ]);
    }

    public function test_worker_can_depart(): void
    {
        $this->prepareAccepted();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('depart'))
            ->assertRedirect($this->detailUrl())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Menuju Lokasi',
        ]);

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesananId,
            'status_pemesanan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseHas(
            'riwayat_status_pemesanan',
            [
                'pemesanan_id' => $this->pemesananId,
                'status_sebelumnya' => 'Siap Dikerjakan',
                'status_baru' => 'Dalam Pengerjaan',
                'diubah_oleh' => $this->petugas->id,
            ]
        );
    }

    // ==========================================
    // 14-16: MEMULAI PEKERJAAN
    // ==========================================

    public function test_start_requires_before_photo(): void
    {
        $this->prepareDeparted();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('start'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount(
            'dokumentasi_pekerjaan',
            0
        );
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $this->prepareDeparted();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('start'), [
                'foto' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount(
            'dokumentasi_pekerjaan',
            0
        );
    }

    public function test_worker_can_start_with_before_photo(): void
    {
        $this->prepareDeparted();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('start'), [
                'foto' => UploadedFile::fake()
                    ->image('sebelum.jpg', 800, 600),

                'keterangan' => 'Kondisi sebelum dibersihkan.',
            ])
            ->assertRedirect($this->detailUrl())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Dalam Pengerjaan',
        ]);

        $this->assertNotNull(
            DB::table('pekerjaan')
                ->where('id', $this->pekerjaanId())
                ->value('waktu_mulai')
        );

        $this->assertDatabaseHas('dokumentasi_pekerjaan', [
            'pekerjaan_id' => $this->pekerjaanId(),
            'jenis_foto' => 'sebelum',
        ]);

        $path = DB::table('dokumentasi_pekerjaan')
            ->where('pekerjaan_id', $this->pekerjaanId())
            ->where('jenis_foto', 'sebelum')
            ->value('path_foto');

        Storage::disk('local')->assertExists($path);
    }

    // ==========================================
    // 17-20: PENYELESAIAN PEKERJAAN
    // ==========================================

    public function test_finish_requires_after_photo(): void
    {
        $this->prepareInProgress();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('finish'), [
                'catatan_petugas' => 'Pekerjaan selesai.',
            ])
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Dalam Pengerjaan',
        ]);
    }

    public function test_finish_requires_work_notes(): void
    {
        $this->prepareInProgress();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('finish'), [
                'foto' => UploadedFile::fake()
                    ->image('sesudah.jpg'),
            ])
            ->assertSessionHasErrors('catatan_petugas');

        $this->assertDatabaseCount(
            'dokumentasi_pekerjaan',
            1
        );
    }

    public function test_worker_can_finish_and_update_order(): void
    {
        $this->prepareInProgress();

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post(
                $this->actionUrl('finish'),
                $this->finishPayload()
            )
            ->assertRedirect($this->detailUrl())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Selesai',
            'catatan_petugas' => 'Pekerjaan selesai dengan baik.',
        ]);

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Selesai',
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesananId,
            'status_pemesanan' => 'Menunggu Pelunasan',
        ]);

        $this->assertDatabaseHas('dokumentasi_pekerjaan', [
            'pekerjaan_id' => $this->pekerjaanId(),
            'jenis_foto' => 'sesudah',
        ]);

        $this->assertDatabaseCount(
            'dokumentasi_pekerjaan',
            2
        );

        $this->assertDatabaseHas(
            'riwayat_status_pemesanan',
            [
                'pemesanan_id' => $this->pemesananId,
                'status_sebelumnya' => 'Dalam Pengerjaan',
                'status_baru' => 'Menunggu Pelunasan',
                'diubah_oleh' => $this->petugas->id,
            ]
        );

        $path = DB::table('dokumentasi_pekerjaan')
            ->where('pekerjaan_id', $this->pekerjaanId())
            ->where('jenis_foto', 'sesudah')
            ->value('path_foto');

        Storage::disk('local')->assertExists($path);

        $this->assertNotNull(
            DB::table('pekerjaan')
                ->where('id', $this->pekerjaanId())
                ->value('waktu_selesai')
        );
    }

    public function test_order_waits_for_other_workers(): void
    {
        $this->prepareInProgress();

        $otherUser = $this->createUser('petugas');

        $otherProfile = $this->createPetugasProfile(
            $otherUser
        );

        $otherAssignment = $this->createPenugasan(
            $this->pemesananId,
            $otherProfile
        );

        DB::table('penugasan')
            ->where('id', $otherAssignment)
            ->update([
                'status_penugasan' => 'Dalam Pengerjaan',
            ]);

        DB::table('pekerjaan')
            ->where('penugasan_id', $otherAssignment)
            ->update([
                'status_pekerjaan' => 'Dalam Pengerjaan',
            ]);

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post(
                $this->actionUrl('finish'),
                $this->finishPayload()
            )
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Selesai',
        ]);

        $this->assertDatabaseHas('penugasan', [
            'id' => $otherAssignment,
            'status_penugasan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesananId,
            'status_pemesanan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseMissing(
            'riwayat_status_pemesanan',
            [
                'pemesanan_id' => $this->pemesananId,
                'status_baru' => 'Menunggu Pelunasan',
            ]
        );
    }

    // ==========================================
    // 21-22: KEAMANAN TAMBAHAN
    // ==========================================

    public function test_photo_is_only_accessible_by_owner(): void
    {
        $this->prepareDeparted();

        $photoId = $this->createBeforePhoto();

        $url = route('petugas.pekerjaan.photo', [
            $this->penugasanId,
            $photoId,
        ]);

        $this->actingAs($this->petugas)
            ->get($url)
            ->assertOk();

        $otherUser = $this->createUser('petugas');

        $this->createPetugasProfile($otherUser);

        $this->actingAs($otherUser)
            ->get($url)
            ->assertNotFound();
    }

    public function test_cancelled_order_cannot_be_processed(): void
    {
        $this->updateStatuses(
            'Diterima',
            'Menunggu Pengerjaan',
            'Dibatalkan'
        );

        $this->actingAs($this->petugas)
            ->from($this->detailUrl())
            ->post($this->actionUrl('depart'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesananId,
            'status_pemesanan' => 'Dibatalkan',
        ]);

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Menunggu Pengerjaan',
        ]);
    }

    // ==========================================
    // 23: DATABASE TRANSACTION & FILE ROLLBACK
    // ==========================================

    public function test_failed_transaction_rolls_back_data_and_photo(): void
    {
        $this->prepareInProgress();

        // Simulasi kegagalan penyimpanan riwayat.
        DB::unprepared("
            CREATE TRIGGER simulate_history_failure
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
            $this->actingAs($this->petugas)
                ->from($this->detailUrl())
                ->post(
                    $this->actionUrl('finish'),
                    $this->finishPayload()
                );

            $this->fail('Database transaction should fail.');

        } catch (QueryException $exception) {

            $this->assertStringContainsString(
                'Simulated history failure',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('pekerjaan', [
            'id' => $this->pekerjaanId(),
            'status_pekerjaan' => 'Dalam Pengerjaan',
            'waktu_selesai' => null,
        ]);

        $this->assertDatabaseHas('penugasan', [
            'id' => $this->penugasanId,
            'status_penugasan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesananId,
            'status_pemesanan' => 'Dalam Pengerjaan',
        ]);

        $this->assertDatabaseMissing(
            'dokumentasi_pekerjaan',
            [
                'pekerjaan_id' => $this->pekerjaanId(),
                'jenis_foto' => 'sesudah',
            ]
        );

        $this->assertDatabaseCount(
            'dokumentasi_pekerjaan',
            1
        );

        $this->assertCount(
            1,
            Storage::disk('local')->allFiles(
                'dokumentasi-pekerjaan'
            )
        );
    }
}