<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id('id_petugas');

            $table->unsignedBigInteger('user_id')->unique();
            $table->foreign('user_id')->references('id_user')->on('users')->restrictOnDelete();

            $table->string('nama_lengkap');
            $table->string('no_telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->text('keahlian')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('penugasan', function (Blueprint $table) {
            $table->id('id_penugasan');

            $table->unsignedBigInteger('pemesanan_id');
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->restrictOnDelete();

            $table->unsignedBigInteger('petugas_id');
            $table->foreign('petugas_id')->references('id_petugas')->on('petugas')->restrictOnDelete();

            $table->unsignedBigInteger('admin_id');
            $table->foreign('admin_id')->references('id_user')->on('users')->restrictOnDelete();

            $table->string('status_penugasan')->default('Menunggu Konfirmasi');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('waktu_penugasan')->nullable();
            $table->timestamp('waktu_respons')->nullable();
            $table->timestamps();

            $table->unique(['pemesanan_id', 'petugas_id']);
            $table->index('status_penugasan');
        });

        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id('id_pekerjaan');

            $table->unsignedBigInteger('penugasan_id')->unique();
            $table->foreign('penugasan_id')->references('id_penugasan')->on('penugasan')->restrictOnDelete();

            $table->string('status_pekerjaan')->default('Menunggu Pengerjaan');
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();

            $table->index('status_pekerjaan');
        });

        Schema::create('dokumentasi_pekerjaan', function (Blueprint $table) {
            $table->id('id_dokumentasi_pekerjaan');

            $table->unsignedBigInteger('pekerjaan_id');
            $table->foreign('pekerjaan_id')->references('id_pekerjaan')->on('pekerjaan')->restrictOnDelete();

            $table->enum('jenis_foto', ['sebelum', 'sesudah']);
            $table->string('path_foto', 255);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['pekerjaan_id', 'jenis_foto']);
        });

        $users = DB::table('users as u')
            ->join('roles as r', 'r.id_role', '=', 'u.role_id')
            ->whereRaw('LOWER(r.nama_role) = ?', ['petugas'])
            ->select('u.id_user', 'u.name', 'u.is_active')
            ->get();

        foreach ($users as $user) {
            DB::table('petugas')->insertOrIgnore([
                'user_id' => $user->id_user,
                'nama_lengkap' => $user->name,
                'is_active' => $user->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_pekerjaan');
        Schema::dropIfExists('pekerjaan');
        Schema::dropIfExists('penugasan');
        Schema::dropIfExists('petugas');
    }
};
