<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('pemesanan_id');
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->cascadeOnDelete();

            $table->decimal('nominal', 18, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('bukti_pembayaran');
            $table->string('status_pembayaran', 30)->default('Menunggu Verifikasi');
            $table->text('catatan_admin')->nullable();

            $table->unsignedBigInteger('verified_by')->nullable();
            $table->foreign('verified_by')->references('id_user')->on('users')->nullOnDelete();

            $table->timestamp('waktu_pembayaran')->nullable();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->timestamps();

            $table->index(['pemesanan_id', 'status_pembayaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
