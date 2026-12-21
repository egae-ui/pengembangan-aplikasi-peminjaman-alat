<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persetujuan extends Model
{
    protected $table = 'persetujuan';
    protected $primaryKey = 'id_persetujuan';
    public $timestamps = false;

    protected $fillable = [
        'id_peminjaman', 'id_admin', 'tanggal_persetujuan', 'keputusan', 'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal_persetujuan' => 'datetime'];
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }
}
