<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemesanan', function (Blueprint $table) {
            $table->id('id_detail_pemesanan');

            $table->unsignedBigInteger('pemesanan_id');
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->cascadeOnDelete();

            $table->unsignedBigInteger('layanan_id');
            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->restrictOnDelete();

            $table->decimal('harga_satuan', 18, 2);
            $table->unsignedInteger('kuantitas');
            $table->unsignedInteger('estimasi_durasi_menit');
            $table->decimal('subtotal', 18, 2);
            $table->timestamps();

            $table->index('pemesanan_id');
            $table->index('layanan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pemesanan');
    }
};
