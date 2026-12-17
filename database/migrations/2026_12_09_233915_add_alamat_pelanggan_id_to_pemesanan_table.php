<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('alamat_pelanggan_id')->nullable();
            $table->foreign('alamat_pelanggan_id')
                ->references('id_alamat_pelanggan')
                ->on('alamat_pelanggan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropForeign(['alamat_pelanggan_id']);
            $table->dropColumn('alamat_pelanggan_id');
        });
    }
};
