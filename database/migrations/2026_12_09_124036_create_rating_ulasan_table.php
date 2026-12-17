<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_ulasan', function (Blueprint $table) {
            $table->id('id_rating_ulasan');

            $table->unsignedBigInteger('pemesanan_id')->unique();
            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('pemesanan')->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');
            $table->text('ulasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_ulasan');
    }
};
