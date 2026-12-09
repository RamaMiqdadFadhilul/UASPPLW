<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel profil petugas
        if (!Schema::hasTable('petugas')) {

            Schema::create('petugas', function (Blueprint $table) {

                $table->id();

                $table->foreignId('user_id')
                    ->unique()
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('nama_lengkap');
                $table->string('no_telepon')->nullable();
                $table->text('alamat')->nullable();
                $table->text('keahlian')->nullable();

                $table->boolean('is_active')->default(true);

                $table->timestamps();
            });
        }

        // T3 - Tabel penugasan
        if (!Schema::hasTable('penugasan')) {

            Schema::create('penugasan', function (Blueprint $table) {

                $table->id();

                $table->foreignId('pemesanan_id')
                    ->constrained('pemesanan')
                    ->restrictOnDelete();

                $table->foreignId('petugas_id')
                    ->constrained('petugas')
                    ->restrictOnDelete();

                $table->foreignId('admin_id')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('status_penugasan')
                    ->default('Menunggu Konfirmasi');

                $table->text('alasan_penolakan')->nullable();

                $table->timestamp('waktu_penugasan')->nullable();
                $table->timestamp('waktu_respons')->nullable();

                $table->timestamps();

                $table->unique([
                    'pemesanan_id',
                    'petugas_id',
                ]);

                $table->index('status_penugasan');
            });
        }

        // T4 - Tabel pelaksanaan pekerjaan
        if (!Schema::hasTable('pekerjaan')) {

            Schema::create('pekerjaan', function (Blueprint $table) {

                $table->id();

                $table->foreignId('penugasan_id')
                    ->unique()
                    ->constrained('penugasan')
                    ->restrictOnDelete();

                $table->string('status_pekerjaan')
                    ->default('Menunggu Pengerjaan');

                $table->timestamp('waktu_mulai')->nullable();
                $table->timestamp('waktu_selesai')->nullable();

                $table->text('catatan_petugas')->nullable();

                $table->timestamps();

                $table->index('status_pekerjaan');
            });
        }

        // T4 - Dokumentasi pekerjaan
        if (!Schema::hasTable('dokumentasi_pekerjaan')) {

            Schema::create(
                'dokumentasi_pekerjaan',
                function (Blueprint $table) {

                    $table->id();

                    $table->foreignId('pekerjaan_id')
                        ->constrained('pekerjaan')
                        ->restrictOnDelete();

                    $table->enum('jenis_foto', [
                        'sebelum',
                        'sesudah',
                    ]);

                    $table->string('path_foto', 255);
                    $table->text('keterangan')->nullable();

                    $table->timestamps();

                    $table->index([
                        'pekerjaan_id',
                        'jenis_foto',
                    ]);
                }
            );
        }

        // Validasi tabel yang sebelumnya sudah tersedia
        $requiredColumns = [
            'petugas' => [
                'id',
                'user_id',
                'nama_lengkap',
                'keahlian',
                'is_active',
                'created_at',
                'updated_at',
            ],
            'penugasan' => [
                'id',
                'pemesanan_id',
                'petugas_id',
                'admin_id',
                'status_penugasan',
                'alasan_penolakan',
                'waktu_penugasan',
                'waktu_respons',
                'created_at',
                'updated_at',
            ],
            'pekerjaan' => [
                'id',
                'penugasan_id',
                'status_pekerjaan',
                'waktu_mulai',
                'waktu_selesai',
                'catatan_petugas',
                'created_at',
                'updated_at',
            ],
            'dokumentasi_pekerjaan' => [
                'id',
                'pekerjaan_id',
                'jenis_foto',
                'path_foto',
                'keterangan',
                'created_at',
                'updated_at',
            ],
        ];

        foreach ($requiredColumns as $table => $columns) {

            if (!Schema::hasColumns($table, $columns)) {

                throw new \RuntimeException(
                    "Struktur tabel {$table} belum kompatibel."
                );
            }
        }

        // Buat profil untuk akun petugas yang belum memilikinya
        $users = DB::table('users as u')
            ->join('roles as r', 'r.id', '=', 'u.role_id')
            ->whereRaw('LOWER(r.nama_role) = ?', ['petugas'])
            ->select(
                'u.id',
                'u.name',
                'u.is_active'
            )
            ->get();

        foreach ($users as $user) {

            DB::table('petugas')->insertOrIgnore([
                'user_id' => $user->id,
                'nama_lengkap' => $user->name,
                'is_active' => $user->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Rollback otomatis dinonaktifkan untuk melindungi '
            . 'data penugasan dan pekerjaan yang sudah tersedia.'
        );
    }
};