<?php

namespace App\Support;

use Illuminate\Database\QueryException;

class Pesan
{
    /** Pesan validasi berbahasa Indonesia. */
    public static function umum(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'unique'         => ':attribute sudah digunakan.',
            'string'         => ':attribute harus berupa teks.',
            'integer'        => ':attribute harus berupa angka bulat.',
            'numeric'        => ':attribute harus berupa angka.',
            'array'          => ':attribute tidak valid.',
            'date'           => ':attribute bukan tanggal yang valid.',
            'email'          => 'Format :attribute tidak valid.',
            'in'             => ':attribute tidak valid.',
            'exists'         => ':attribute tidak ditemukan.',
            'required_if'    => ':attribute wajib diisi.',
            'after_or_equal' => ':attribute tidak boleh sebelum :date.',
            'lte'            => ':attribute tidak boleh melebihi :value.',
            'max.string'     => ':attribute maksimal :max karakter.',
            'max.numeric'    => ':attribute maksimal :max.',
            'min.string'     => ':attribute minimal :min karakter.',
            'min.numeric'    => ':attribute minimal :min.',
            'min.array'      => 'Pilih minimal :min alat.',
        ];
    }

    public static function atribut(): array
    {
        return [
            'nama' => 'Nama', 'username' => 'Username', 'password' => 'Password',
            'email' => 'Email', 'no_hp' => 'No. HP', 'alamat' => 'Alamat',
            'role' => 'Role', 'status' => 'Status',
            'nama_kategori' => 'Nama kategori', 'keterangan' => 'Keterangan',
            'id_kategori' => 'Kategori', 'kode_alat' => 'Kode alat', 'nama_alat' => 'Nama alat',
            'merk' => 'Merk', 'spesifikasi' => 'Spesifikasi', 'jumlah_total' => 'Jumlah total',
            'stok_tersedia' => 'Stok tersedia', 'stok_baik' => 'Stok baik',
            'stok_rusak_ringan' => 'Stok rusak ringan', 'stok_rusak_berat' => 'Stok rusak berat',
            'items.*.baik' => 'Jumlah baik', 'items.*.rusak_ringan' => 'Jumlah rusak ringan',
            'items.*.rusak_berat' => 'Jumlah rusak berat', 'items.*.hilang' => 'Jumlah hilang', 'kondisi' => 'Kondisi', 'lokasi' => 'Lokasi',
            'id_user' => 'Peminjam', 'tanggal_pinjam' => 'Tanggal pinjam',
            'tanggal_rencana_kembali' => 'Tanggal rencana kembali', 'keperluan' => 'Keperluan',
            'items' => 'Daftar alat', 'items.*.id_alat' => 'Alat', 'items.*.jumlah' => 'Jumlah', 'items.*.kondisi' => 'Kondisi',
            'items.*.jumlah_dikembalikan' => 'Jumlah dikembalikan',
            'items.*.kondisi_alat' => 'Kondisi alat', 'items.*.keterangan' => 'Keterangan',
            'keputusan' => 'Keputusan', 'catatan' => 'Catatan',
            'id_peminjaman' => 'Peminjaman', 'tanggal_kembali' => 'Tanggal kembali',
            'id_petugas' => 'Petugas', 'jenis' => 'Jenis laporan',
            'dari' => 'Tanggal awal', 'sampai' => 'Tanggal akhir',
        ];
    }

    /** Ambil teks pesan dari error database (termasuk SIGNAL dari trigger / procedure). */
    public static function dariDb(QueryException $e): string
    {
        return $e->errorInfo[2] ?? $e->getMessage();
    }

    /** True bila error karena data masih dipakai tabel lain (foreign key). */
    public static function masihDipakai(QueryException $e): bool
    {
        return (int) ($e->errorInfo[1] ?? 0) === 1451;
    }
}
