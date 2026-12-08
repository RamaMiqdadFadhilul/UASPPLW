<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->foreignId('layanan_id')
                ->constrained('layanan', 'id_layanan')
                ->restrictOnDelete();

            $table->decimal('harga_satuan', 15, 2);
            $table->integer('kuantitas');
            $table->integer('estimasi_durasi_menit');
            $table->decimal('subtotal', 15, 2);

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