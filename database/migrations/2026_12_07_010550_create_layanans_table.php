<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id('id_layanan');
            $table->foreignId('id_kategori')
                ->constrained('kategori_layanan', 'id_kategori');
            $table->string('nama_layanan', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_satuan', 12, 2);
            $table->string('satuan_harga', 20);
            $table->unsignedInteger('estimasi_durasi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('id_kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
