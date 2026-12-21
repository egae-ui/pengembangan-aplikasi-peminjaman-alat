<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PeminjamanService
{
    /**
     * Simpan pengajuan peminjaman (tabel peminjaman + detail_peminjaman)
     * dalam satu transaksi: COMMIT jika sukses, ROLLBACK jika ada kegagalan.
     */
    public function ajukan(int $idUser, array $data, array $items): Peminjaman
    {
        $items = $this->gabungkan($items);

        if (! $items) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu alat.']);
        }

        return DB::transaction(function () use ($idUser, $data, $items) {
            $alat = Alat::whereIn('id_alat', array_keys($items))->lockForUpdate()->get()->keyBy('id_alat');

            foreach ($items as $idAlat => $jumlah) {
                $a = $alat->get($idAlat);

                if (! $a) {
                    throw ValidationException::withMessages(['items' => 'Alat yang dipilih tidak ditemukan.']);
                }
                if ($jumlah > $a->stok_tersedia) {
                    throw ValidationException::withMessages([
                        'items' => "Jumlah {$a->nama_alat} melebihi stok tersedia ({$a->stok_tersedia}).",
                    ]);
                }
            }

            $peminjaman = Peminjaman::create([
                'kode_peminjaman'         => 'PJM-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                'id_user'                 => $idUser,
                'tanggal_pengajuan'       => now()->toDateString(),
                'tanggal_pinjam'          => $data['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $data['tanggal_rencana_kembali'],
                'keperluan'               => $data['keperluan'],
                'status'                  => 'diajukan',
            ]);

            foreach ($items as $idAlat => $jumlah) {
                $peminjaman->detail()->create(['id_alat' => $idAlat, 'jumlah' => $jumlah]);
            }

            LogAktivitas::catat("Mengajukan peminjaman {$peminjaman->kode_peminjaman}");

            return $peminjaman;
        });
    }

    /** Gabungkan baris alat yang sama dan buang baris kosong. Hasil: [id_alat => jumlah]. */
    private function gabungkan(array $items): array
    {
        $hasil = [];

        foreach ($items as $item) {
            $id = (int) ($item['id_alat'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);

            if ($id > 0 && $jumlah > 0) {
                $hasil[$id] = ($hasil[$id] ?? 0) + $jumlah;
            }
        }

        return $hasil;
    }
}
