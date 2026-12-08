<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_pemesanan')->unique();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggan')
                ->restrictOnDelete();

            $table->foreignId('jenis_properti_id')
                ->constrained('jenis_properti')
                ->restrictOnDelete();

            $table->foreignId('area_layanan_id')
                ->constrained('area_layanan')
                ->restrictOnDelete();

            $table->text('alamat_pengerjaan');
            $table->date('tanggal_jadwal');
            $table->time('jam_mulai');
            $table->timestamp('estimasi_selesai');

            $table->text('catatan_pelanggan')->nullable();

            $table->decimal('total_tagihan', 15, 2);

            $table->string('status_pemesanan')
                ->default('Menunggu Verifikasi');

            $table->timestamps();

            $table->index('pelanggan_id');
            $table->index('jenis_properti_id');
            $table->index('area_layanan_id');
            $table->index('tanggal_jadwal');
            $table->index('status_pemesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};