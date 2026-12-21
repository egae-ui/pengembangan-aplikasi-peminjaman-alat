<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

/**
 * Data contoh alat untuk jurusan Rekayasa Perangkat Lunak (RPL).
 * Aman dijalankan berulang: data dicocokkan lewat kode_alat dan nama_kategori.
 *
 * Format tiap alat:
 * [kode, nama, merk, spesifikasi, jumlah, lokasi, kondisi (opsional, default 'baik')]
 */
class AlatRplSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Perangkat Komputer' => [
                'keterangan' => 'Komputer dan perlengkapan utama untuk praktik pemrograman.',
                'alat' => [
                    ['PK-001', 'Laptop Praktik',          'ASUS Vivobook 14', 'Intel Core i5, RAM 8 GB, SSD 512 GB, Windows 11', 10, 'Lab RPL 1'],
                    ['PK-003', 'PC Desktop',              'HP ProDesk 400 G7', 'Intel Core i5, RAM 8 GB, SSD 256 GB', 12, 'Lab RPL 1'],
                    ['PK-004', 'Monitor Tambahan 24 inci', 'LG 24MK430H', 'Full HD IPS, HDMI + VGA', 8, 'Lab RPL 2'],
                    ['PK-006', 'Monitor 22 inci (layar retak)', 'Samsung S22', 'Layar retak, tidak layak dipakai', 2, 'Gudang Alat', 'rusak_berat'],
                ],
            ],
            'Perangkat Presentasi' => [
                'keterangan' => 'Perlengkapan untuk presentasi proyek dan demo aplikasi.',
                'alat' => [
                    ['PR-001', 'Proyektor',               'Epson EB-X06', '3600 lumen, XGA, HDMI + VGA', 3, 'Ruang Media'],
                    ['PR-004', 'Speaker Portabel',        'JBL Go 3', 'Bluetooth, baterai 5 jam', 3, 'Ruang Media', 'rusak_ringan'],
                ],
            ],
            'Perangkat Jaringan' => [
                'keterangan' => 'Perangkat jaringan untuk menguji aplikasi web dan server lokal.',
                'alat' => [
                    ['JR-001', 'Router',                  'MikroTik hAP ac2', 'Dual band, 5 port Gigabit', 4, 'Lab RPL 2'],
                    ['JR-002', 'Switch 8 Port',           'TP-Link TL-SG108', 'Gigabit unmanaged', 4, 'Lab RPL 2'],
                ],
            ],
            'Mobile dan Pengujian' => [
                'keterangan' => 'Perangkat fisik untuk menguji aplikasi mobile dan tampilan responsif.',
                'alat' => [
                    ['MB-001', 'Smartphone Android Uji',  'Xiaomi Redmi Note 12', 'Android 13, RAM 6 GB, mode pengembang aktif', 5, 'Lab RPL 1'],
                    ['MB-003', 'Tablet Uji',              'Samsung Galaxy Tab A8', 'Layar 10,5 inci, Android 13', 3, 'Lab RPL 1'],
                ],
            ],
            'IoT dan Mikrokontroler' => [
                'keterangan' => 'Papan mikrokontroler dan komponen dasar untuk proyek IoT.',
                'alat' => [
                    ['IO-001', 'Arduino Uno R3',          'Arduino', 'ATmega328P, 14 pin digital, USB-B', 10, 'Lab RPL 2'],
                    ['IO-002', 'ESP32 DevKit V1',         'Espressif', 'WiFi + Bluetooth, 30 pin', 10, 'Lab RPL 2'],
                    ['IO-003', 'Raspberry Pi 4 Model B',  'Raspberry Pi', 'RAM 4 GB, WiFi, Bluetooth, termasuk adaptor', 5, 'Lab RPL 2'],
                ],
            ],
            'Desain dan Multimedia' => [
                'keterangan' => 'Perangkat pendukung desain antarmuka (UI/UX) dan dokumentasi.',
                'alat' => [
                    ['MM-001', 'Graphic Tablet',          'Huion H430P', 'Area kerja 4,8 x 3 inci, pena tanpa baterai', 4, 'Lab RPL 1'],
                ],
            ],
            'Penyimpanan dan Aksesori' => [
                'keterangan' => 'Media penyimpanan dan kabel penghubung.',
                'alat' => [
                    ['AK-002', 'Hard Disk Eksternal 1 TB', 'WD Elements', 'USB 3.0, 2,5 inci', 5, 'Gudang Alat'],
                ],
            ],
        ];

        foreach ($data as $namaKategori => $isi) {
            $kategori = Kategori::updateOrCreate(
                ['nama_kategori' => $namaKategori],
                ['keterangan' => $isi['keterangan']]
            );

            foreach ($isi['alat'] as $a) {
                [$kode, $nama, $merk, $spesifikasi, $jumlah, $lokasi] = $a;
                $kondisi = $a[6] ?? 'baik';

                // Contoh alat dengan kondisi campuran: [baik, rusak ringan, rusak berat]
                $campuran = ['PK-001' => [6, 2, 2]];
                $rinci = ['baik' => 0, 'rusak_ringan' => 0, 'rusak_berat' => 0];
                $rinci[$kondisi] = $jumlah;
                if (isset($campuran[$kode])) {
                    $rinci = array_combine(array_keys($rinci), $campuran[$kode]);
                }

                Alat::updateOrCreate(['kode_alat' => $kode], [
                    'id_kategori'   => $kategori->id_kategori,
                    'nama_alat'     => $nama,
                    'merk'          => $merk,
                    'spesifikasi'   => $spesifikasi,
                    'jumlah_total'  => $jumlah,
                    'stok_tersedia' => $jumlah,
                    'stok_baik'         => $rinci['baik'],
                    'stok_rusak_ringan' => $rinci['rusak_ringan'],
                    'stok_rusak_berat'  => $rinci['rusak_berat'],
                    'kondisi'       => $kondisi,
                    'lokasi'        => $lokasi,
                ]);
            }
        }
    }
}
