<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('nomor_pemesanan')->unique();

            $table->unsignedBigInteger('pelanggan_id');
            $table->foreign('pelanggan_id')->references('id_user')->on('users')->cascadeOnDelete();

            $table->unsignedBigInteger('jenis_properti_id');
            $table->foreign('jenis_properti_id')->references('id_jenis_properti')->on('jenis_properti')->restrictOnDelete();

            $table->unsignedBigInteger('area_layanan_id')->nullable();
            $table->text('alamat_pengerjaan');
            $table->date('tanggal_jadwal');
            $table->string('jam_mulai', 10);
            $table->dateTime('estimasi_selesai');
            $table->text('catatan_pelanggan')->nullable();
            $table->decimal('total_tagihan', 18, 2);
            $table->string('status_pemesanan');
            $table->timestamps();

            $table->index(['pelanggan_id', 'status_pemesanan']);
            $table->index('tanggal_jadwal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
