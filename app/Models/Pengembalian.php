<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    public $timestamps = false;

    protected $fillable = [
        'id_peminjaman', 'tanggal_kembali', 'id_petugas', 'catatan', 'status',
    ];

    public const TARIF_DENDA = 5000; // rupiah per hari keterlambatan

    public function hariTerlambat(): int
    {
        $rencana = $this->peminjaman->tanggal_rencana_kembali;

        return $this->tanggal_kembali->greaterThan($rencana)
            ? (int) $rencana->diffInDays($this->tanggal_kembali)
            : 0;
    }

    public function denda(): int
    {
        return $this->hariTerlambat() * self::TARIF_DENDA;
    }

    protected function casts(): array
    {
        return [
            'tanggal_kembali' => 'date',
            'created_at'      => 'datetime',
        ];
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function detail()
    {
        return $this->hasMany(DetailPengembalian::class, 'id_pengembalian', 'id_pengembalian');
    }
}
