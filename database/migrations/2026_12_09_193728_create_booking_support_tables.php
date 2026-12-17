<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_jenis_properti', function (Blueprint $table) {
            $table->id('id_layanan_jenis_properti');

            $table->unsignedBigInteger('layanan_id');
            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->restrictOnDelete();

            $table->unsignedBigInteger('jenis_properti_id');
            $table->foreign('jenis_properti_id')->references('id_jenis_properti')->on('jenis_properti')->restrictOnDelete();

            $table->unique(['layanan_id', 'jenis_properti_id']);
            $table->timestamps();
        });

        $migration = require database_path('migration-drafts/03_create_riwayat_status_pemesanan_table.php');
        $migration->up();
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pemesanan');
        Schema::dropIfExists('layanan_jenis_properti');
    }
};
