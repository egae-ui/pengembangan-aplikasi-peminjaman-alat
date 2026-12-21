<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_peminjaman');
            $table->unsignedInteger('id_alat');
            $table->integer('jumlah');
            $table->text('keterangan')->nullable();

            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjaman')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_alat')->references('id_alat')->on('alat')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
