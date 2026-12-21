<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->increments('id_detail_pengembalian');
            $table->unsignedInteger('id_pengembalian');
            $table->unsignedInteger('id_alat');
            $table->integer('jumlah_dikembalikan');
            $table->enum('kondisi_alat', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->text('keterangan')->nullable();

            $table->foreign('id_pengembalian')->references('id_pengembalian')->on('pengembalian')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('id_alat')->references('id_alat')->on('alat')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};
