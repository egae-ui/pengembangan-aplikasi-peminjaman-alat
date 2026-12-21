<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persetujuan', function (Blueprint $table) {
            $table->increments('id_persetujuan');
            $table->unsignedInteger('id_peminjaman');
            $table->unsignedInteger('id_admin');
            $table->dateTime('tanggal_persetujuan')->nullable();
            $table->enum('keputusan', ['disetujui', 'ditolak']);
            $table->text('catatan')->nullable();

            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjaman')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_admin')->references('id_user')->on('users')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persetujuan');
    }
};
