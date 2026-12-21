<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['nama' => 'Administrator', 'username' => 'admin',    'role' => 'admin'],
            ['nama' => 'Petugas Satu',  'username' => 'petugas',  'role' => 'petugas'],
            ['nama' => 'Peminjam Satu', 'username' => 'peminjam', 'role' => 'peminjam'],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(
                ['username' => $a['username']],
                $a + ['password' => 'password123', 'status' => 'aktif'] // di-hash otomatis oleh cast
            );
        }
    }
}
