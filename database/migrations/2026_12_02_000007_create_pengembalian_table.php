<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->increments('id_pengembalian');
            $table->unsignedInteger('id_peminjaman');
            $table->date('tanggal_kembali');
            $table->unsignedInteger('id_petugas')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['proses', 'selesai'])->default('proses');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjaman')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_petugas')->references('id_user')->on('users')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
