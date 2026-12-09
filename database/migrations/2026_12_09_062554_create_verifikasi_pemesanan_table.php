<?php
// database/migrations/2026_12_09_000001_create_verifikasi_pemesanan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('verifikasi_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->string('status_verifikasi', 30); // disetujui | ditolak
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