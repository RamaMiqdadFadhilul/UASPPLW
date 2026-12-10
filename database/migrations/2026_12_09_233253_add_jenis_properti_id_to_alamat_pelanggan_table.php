<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alamat_pelanggan', function (Blueprint $table) {
            $table->foreignId('jenis_properti_id')
                ->nullable()
                ->after('user_id')
                ->constrained('jenis_properti')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('alamat_pelanggan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jenis_properti_id');
        });
    }
};