<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sql = file_get_contents(database_path('sql/routines.sql'));
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);      // buang komentar
        $sql = preg_replace('/^\s*DELIMITER.*$/mi', '', $sql); // buang perintah DELIMITER

        foreach (explode('$$', $sql) as $statement) {
            $statement = trim($statement);
            if ($statement !== '') {
                DB::unprepared($statement);
            }
        }
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_peminjaman_cek_stok');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_peminjaman_kurangi_stok');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pengembalian_tambah_stok');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_serahkan_alat');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_selesaikan_pengembalian');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_hitung_denda');
    }
};
