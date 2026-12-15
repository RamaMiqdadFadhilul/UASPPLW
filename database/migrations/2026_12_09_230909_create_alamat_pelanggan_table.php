<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat_pelanggan', function (Blueprint $table) {
            $table->id('id_alamat_pelanggan');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id_user')->on('users')->cascadeOnDelete();

            $table->string('label_alamat', 50);
            $table->string('nama_penerima', 120)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat_lengkap');
            $table->string('kecamatan', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_pelanggan');
    }
};
