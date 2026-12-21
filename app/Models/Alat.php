<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori', 'kode_alat', 'nama_alat', 'merk', 'spesifikasi',
        'jumlah_total', 'stok_tersedia', 'kondisi', 'lokasi',
        'stok_baik', 'stok_rusak_ringan', 'stok_rusak_berat',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_alat', 'id_alat');
    }

    public function detailPengembalian()
    {
        return $this->hasMany(DetailPengembalian::class, 'id_alat', 'id_alat');
    }
}
