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
    /** Kondisi unit yang boleh dipilih peminjam saat mengajukan. */
    private const KONDISI = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat'];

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

            foreach ($items as $idAlat => $rinci) {
                $a = $alat->get($idAlat);

                if (! $a) {
                    throw ValidationException::withMessages(['items' => 'Alat yang dipilih tidak ditemukan.']);
                }

                $total = $rinci['baik'] + $rinci['rusak_ringan'] + $rinci['rusak_berat'];
                if ($total > $a->stok_tersedia) {
                    throw ValidationException::withMessages([
                        'items' => "Jumlah {$a->nama_alat} melebihi stok tersedia ({$a->stok_tersedia}).",
                    ]);
                }

                // Jumlah tiap kondisi tidak boleh melebihi stok kondisi tersebut
                foreach (self::KONDISI as $kunci => $label) {
                    $stok = (int) $a->{'stok_' . $kunci};
                    if ($rinci[$kunci] > $stok) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$a->nama_alat} kondisi {$label} hanya {$stok}.",
                        ]);
                    }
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

            // Pilihan kondisi disimpan di kolom ambil_* dan dipakai trigger saat alat diserahkan
            foreach ($items as $idAlat => $rinci) {
                $peminjaman->detail()->create([
                    'id_alat'            => $idAlat,
                    'jumlah'             => $rinci['baik'] + $rinci['rusak_ringan'] + $rinci['rusak_berat'],
                    'keterangan'         => $rinci['keterangan'],
                    'ambil_baik'         => $rinci['baik'],
                    'ambil_rusak_ringan' => $rinci['rusak_ringan'],
                    'ambil_rusak_berat'  => $rinci['rusak_berat'],
                ]);
            }

            LogAktivitas::catat("Mengajukan peminjaman {$peminjaman->kode_peminjaman}");

            return $peminjaman;
        });
    }

    /**
     * Gabungkan baris alat yang sama dan buang baris kosong.
     * Hasil: [id_alat => ['baik' => n, 'rusak_ringan' => n, 'rusak_berat' => n, 'keterangan' => teks|null]].
     */
    private function gabungkan(array $items): array
    {
        $hasil = [];

        foreach ($items as $item) {
            $id = (int) ($item['id_alat'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);
            $kondisi = (string) ($item['kondisi'] ?? 'baik');

            if ($id < 1 || $jumlah < 1 || ! isset(self::KONDISI[$kondisi])) {
                continue;
            }

            $hasil[$id] ??= ['baik' => 0, 'rusak_ringan' => 0, 'rusak_berat' => 0, 'catatan' => []];
            $hasil[$id][$kondisi] += $jumlah;

            $ket = trim((string) ($item['keterangan'] ?? ''));
            if ($ket !== '' && ! in_array($ket, $hasil[$id]['catatan'], true)) {
                $hasil[$id]['catatan'][] = $ket;
            }
        }

        foreach ($hasil as &$h) {
            $h['keterangan'] = $h['catatan'] ? implode('; ', $h['catatan']) : null;
            unset($h['catatan']);
        }
        unset($h);

        return $hasil;
    }
}
