<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->foreignId('alamat_pelanggan_id')
                ->nullable()
                ->constrained('alamat_pelanggan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('alamat_pelanggan_id');
        });
    }
};