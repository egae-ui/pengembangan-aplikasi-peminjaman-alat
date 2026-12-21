<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $timestamps = false;

    protected $fillable = [
        'kode_peminjaman', 'id_user', 'tanggal_pengajuan', 'tanggal_pinjam',
        'tanggal_rencana_kembali', 'keperluan', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan'       => 'date',
            'tanggal_pinjam'          => 'date',
            'tanggal_rencana_kembali' => 'date',
            'created_at'              => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function persetujuan()
    {
        return $this->hasOne(Persetujuan::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }
}
