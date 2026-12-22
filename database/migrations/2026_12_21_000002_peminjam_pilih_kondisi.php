<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sql = file_get_contents(database_path('sql/pilih_kondisi.sql'));
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);      // buang komentar
        $sql = preg_replace('/^\s*DELIMITER.*$/mi', '', $sql); // buang perintah DELIMITER

        foreach (explode('$$', $sql) as $statement) {
            if (trim($statement) !== '') {
                DB::unprepared(trim($statement));
            }
        }
    }
};
