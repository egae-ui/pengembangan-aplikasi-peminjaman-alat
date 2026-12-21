<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama', 'username', 'password', 'email', 'no_hp', 'alamat', 'role', 'status',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password'   => 'hashed',
            'created_at' => 'datetime',
        ];
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_user', 'id_user');
    }

    public function persetujuan()
    {
        return $this->hasMany(Persetujuan::class, 'id_admin', 'id_user');
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'id_petugas', 'id_user');
    }

    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'id_user', 'id_user');
    }
}
