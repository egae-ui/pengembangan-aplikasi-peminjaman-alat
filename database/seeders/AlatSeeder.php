<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Elektronik' => [
                ['EL-001', 'Laptop', 'ASUS', 'RAM 8 GB, SSD 256 GB', 5, 'Lab Komputer'],
                ['EL-002', 'Proyektor', 'Epson', '3600 lumen, HDMI', 3, 'Ruang Media'],
            ],
            'Jaringan' => [
                ['JR-001', 'Crimping Tool', 'Krisbow', 'Untuk kabel RJ45', 6, 'Lab Jaringan'],
                ['JR-002', 'LAN Tester', 'Dtech', 'RJ45 / RJ11', 4, 'Lab Jaringan'],
            ],
            'Praktik Umum' => [
                ['PU-001', 'Multimeter Digital', 'Sanwa', 'AC/DC, resistansi', 8, 'Gudang Alat'],
                ['PU-002', 'Obeng Set', 'Tekiro', '32 in 1', 10, 'Gudang Alat'],
            ],
        ];

        foreach ($data as $namaKategori => $daftar) {
            $kategori = Kategori::firstOrCreate(['nama_kategori' => $namaKategori]);

            foreach ($daftar as [$kode, $nama, $merk, $spesifikasi, $jumlah, $lokasi]) {
                Alat::updateOrCreate(['kode_alat' => $kode], [
                    'id_kategori'   => $kategori->id_kategori,
                    'nama_alat'     => $nama,
                    'merk'          => $merk,
                    'spesifikasi'   => $spesifikasi,
                    'jumlah_total'  => $jumlah,
                    'stok_tersedia' => $jumlah,
                    'stok_baik'     => $jumlah,
                    'stok_rusak_ringan' => 0,
                    'stok_rusak_berat'  => 0,
                    'kondisi'       => 'baik',
                    'lokasi'        => $lokasi,
                ]);
            }
        }
    }
}
