<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('verifikasi_pemesanan', function (Blueprint $table) {
            $table->id('id_verifikasi_pemesanan');

            $table->unsignedBigInteger('pemesanan_id');
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->cascadeOnDelete();

            $table->unsignedBigInteger('admin_id');
            $table->foreign('admin_id')->references('id_user')->on('users')->restrictOnDelete();

            $table->string('status_verifikasi', 30);
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_verifikasi');
            $table->timestamps();

            $table->index(['pemesanan_id', 'status_verifikasi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_pemesanan');
    }
};
