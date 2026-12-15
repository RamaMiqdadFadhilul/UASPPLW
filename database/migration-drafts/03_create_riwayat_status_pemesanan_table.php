<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status_pemesanan', function (Blueprint $table) {
            $table->id('id_riwayat_status_pemesanan');

            $table->unsignedBigInteger('pemesanan_id');
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->restrictOnDelete();

            $table->string('status_sebelumnya')->nullable();
            $table->string('status_baru');

            $table->unsignedBigInteger('diubah_oleh');
            $table->foreign('diubah_oleh')->references('id_user')->on('users')->restrictOnDelete();

            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('pemesanan_id');
            $table->index('diubah_oleh');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pemesanan');
    }
};
