<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alamat_pelanggan', function (Blueprint $table) {
            $table->unsignedBigInteger('jenis_properti_id')->nullable();
            $table->foreign('jenis_properti_id')
                ->references('id_jenis_properti')
                ->on('jenis_properti')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('alamat_pelanggan', function (Blueprint $table) {
            $table->dropForeign(['jenis_properti_id']);
            $table->dropColumn('jenis_properti_id');
        });
    }
};
