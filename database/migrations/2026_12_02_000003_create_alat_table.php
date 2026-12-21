<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->increments('id_alat');
            $table->unsignedInteger('id_kategori');
            $table->string('kode_alat', 30)->unique();
            $table->string('nama_alat', 100);
            $table->string('merk', 100)->nullable();
            $table->text('spesifikasi')->nullable();
            $table->integer('jumlah_total')->default(0);
            $table->integer('stok_tersedia')->default(0);
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->string('lokasi', 100)->nullable();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
