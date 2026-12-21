<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'aktivitas', 'waktu', 'ip_address',
    ];

    /** Catat aktivitas user yang sedang login. */
    public static function catat(string $aktivitas, ?int $idUser = null): void
    {
        $idUser ??= auth()->id();

        if (! $idUser) {
            return;
        }

        static::create([
            'id_user'    => $idUser,
            'aktivitas'  => mb_substr($aktivitas, 0, 255),
            'ip_address' => request()->ip(),
        ]);
    }

    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
