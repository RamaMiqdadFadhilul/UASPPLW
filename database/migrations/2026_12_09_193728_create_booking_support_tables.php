<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('layanan_jenis_properti')) {
            Schema::create('layanan_jenis_properti', function (Blueprint $table) {
                $table->id();

                $table->foreignId('layanan_id')
                    ->constrained('layanan', 'id_layanan')
                    ->restrictOnDelete();

                $table->foreignId('jenis_properti_id')
                    ->constrained('jenis_properti')
                    ->restrictOnDelete();

                $table->unique([
                    'layanan_id',
                    'jenis_properti_id',
                ]);

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('riwayat_status_pemesanan')) {
            $migration = require database_path(
                'migration-drafts/03_create_riwayat_status_pemesanan_table.php'
            );

            $migration->up();
        }
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Migration ini mengadopsi tabel yang mungkin sudah berisi data. Rollback memerlukan peninjauan manual.'
        );
    }
};