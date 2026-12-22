<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\DetailPengembalian;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'proses');

        $pengembalian = Pengembalian::with('peminjaman.user:id_user,nama')
            ->when(in_array($status, ['proses', 'selesai'], true), fn ($x) => $x->where('status', $status))
            ->orderByDesc('id_pengembalian')
            ->limit(1000)->get();

        return view('petugas.pengembalian.index', compact('pengembalian', 'status'));
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.detail.alat', 'detail.alat', 'petugas']);

        return view('petugas.pengembalian.show', [
            'pengembalian' => $pengembalian,
            'baris'        => $pengembalian->status === 'proses' ? $this->susunBaris($pengembalian, old('items')) : [],
        ]);
    }

    /** Simpan hasil pemeriksaan fisik lalu selesaikan pengembalian lewat stored procedure. */
    public function selesai(Request $request, Pengembalian $pengembalian)
    {
        if ($pengembalian->status !== 'proses') {
            return back()->with('error', 'Pengembalian ini sudah selesai.');
        }

        $pengembalian->load('peminjaman.detail.alat');
        $tanggalPinjam = $pengembalian->peminjaman->tanggal_pinjam->toDateString();

        $request->validate([
            'tanggal_kembali'    => ['required', 'date', 'after_or_equal:' . $tanggalPinjam],
            'items'              => ['required', 'array'],
            'items.*.id_alat'    => ['required', 'integer'],
            'items.*.jumlah'     => ['required', 'integer', 'min:0'],
            'items.*.kondisi'    => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])],
            'items.*.keterangan' => ['nullable', 'string', 'max:500'],
            'catatan'            => ['nullable', 'string'],
        ], Pesan::umum() + [
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ], Pesan::atribut());

        // Kelompokkan isian per alat dan per kondisi: [id_alat][kondisi] => ['jumlah' => n, 'ket' => [...]]
        $perAlat = [];
        foreach ($request->input('items') as $in) {
            $n = (int) $in['jumlah'];
            if ($n < 1) {
                continue;
            }

            $id = (int) $in['id_alat'];
            $kondisi = $in['kondisi'];
            $perAlat[$id][$kondisi]['jumlah'] = ($perAlat[$id][$kondisi]['jumlah'] ?? 0) + $n;

            $ket = trim((string) ($in['keterangan'] ?? ''));
            if ($ket !== '') {
                $perAlat[$id][$kondisi]['ket'][] = $ket;
            }
        }

        // Susun baris dari alat yang dipinjam, bukan dari id yang dikirim browser
        $dipinjam = $pengembalian->peminjaman->detail->keyBy('id_alat');

        if (array_diff_key($perAlat, $dipinjam->all())) {
            throw ValidationException::withMessages(['items' => 'Ada alat yang tidak termasuk dalam peminjaman ini.']);
        }

        $baris = [];
        foreach ($dipinjam as $idAlat => $d) {
            $rinci = $perAlat[$idAlat] ?? [];
            $total = array_sum(array_column($rinci, 'jumlah'));

            if ($total !== (int) $d->jumlah) {
                throw ValidationException::withMessages([
                    'items' => "Total {$d->alat->nama_alat} harus sama dengan jumlah dipinjam ({$d->jumlah}), sekarang {$total}.",
                ]);
            }

            foreach ($rinci as $kondisi => $isi) {
                $baris[] = [
                    'id_pengembalian'     => $pengembalian->id_pengembalian,
                    'id_alat'             => $idAlat,
                    'jumlah_dikembalikan' => $isi['jumlah'],
                    'kondisi_alat'        => $kondisi,
                    'keterangan'          => isset($isi['ket']) ? implode('; ', array_unique($isi['ket'])) : null,
                ];
            }
        }

        // Langkah 1: simpan rincian pemeriksaan (transaksi)
        DB::transaction(function () use ($pengembalian, $baris, $request) {
            DetailPengembalian::where('id_pengembalian', $pengembalian->id_pengembalian)->delete();
            DetailPengembalian::insert($baris);
            $pengembalian->update([
                'tanggal_kembali' => $request->input('tanggal_kembali'),
                'catatan'         => $request->input('catatan'),
                'id_petugas'      => auth()->id(),
            ]);
        });

        // Langkah 2: selesaikan (status + stok via trigger) di dalam stored procedure
        try {
            DB::statement('CALL sp_selesaikan_pengembalian(?, ?, ?)', [$pengembalian->id_pengembalian, auth()->id(), $request->ip()]);
        } catch (QueryException $e) {
            return back()->with('error', Pesan::dariDb($e));
        }

        $pengembalian->refresh()->load('peminjaman');

        return redirect()->route('petugas.pengembalian.index')->with(
            'sukses',
            'Pengembalian selesai.' . ($pengembalian->denda() > 0
                ? ' Terlambat ' . $pengembalian->hariTerlambat() . ' hari, denda Rp ' . number_format($pengembalian->denda(), 0, ',', '.') . '.'
                : '')
        );
    }

    /**
     * Baris isian pemeriksaan: [['d' => detail_peminjaman, 'jumlah' => n, 'kondisi' => k, 'keterangan' => teks], ...].
     * Urutan: isian sebelumnya (jika validasi gagal), data yang pernah disimpan, atau kondisi saat diserahkan.
     */
    private function susunBaris(Pengembalian $pengembalian, $old): array
    {
        $detail = $pengembalian->peminjaman->detail;
        $baris = [];

        if (is_array($old)) {
            foreach ($old as $r) {
                $d = $detail->firstWhere('id_alat', (int) ($r['id_alat'] ?? 0));
                if ($d) {
                    $baris[] = ['d' => $d, 'jumlah' => $r['jumlah'] ?? 0, 'kondisi' => $r['kondisi'] ?? 'baik', 'keterangan' => $r['keterangan'] ?? ''];
                }
            }
            if ($baris) {
                return $baris;
            }
        }

        $lama = $pengembalian->detail->groupBy('id_alat');

        foreach ($detail as $d) {
            if ($lama->has($d->id_alat)) {
                foreach ($lama[$d->id_alat] as $l) {
                    $baris[] = ['d' => $d, 'jumlah' => $l->jumlah_dikembalikan, 'kondisi' => $l->kondisi_alat, 'keterangan' => $l->keterangan];
                }
                continue;
            }

            $awal = ['baik' => (int) $d->ambil_baik, 'rusak_ringan' => (int) $d->ambil_rusak_ringan, 'rusak_berat' => (int) $d->ambil_rusak_berat];
            if (array_sum($awal) !== (int) $d->jumlah) {
                $awal = ['baik' => (int) $d->jumlah];
            }
            foreach (array_filter($awal) as $kondisi => $n) {
                $baris[] = ['d' => $d, 'jumlah' => $n, 'kondisi' => $kondisi, 'keterangan' => ''];
            }
        }

        return $baris;
    }
}
