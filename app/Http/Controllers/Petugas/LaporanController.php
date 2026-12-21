<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    private const BATAS_CETAK = 500;

    public function index(Request $request)
    {
        $input = $request->validate([
            'jenis'  => ['nullable', Rule::in(['peminjaman', 'pengembalian', 'stok'])],
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], Pesan::umum(), Pesan::atribut());

        $jenis  = $input['jenis'] ?? 'peminjaman';
        $dari   = $input['dari'] ?? now()->startOfMonth()->toDateString();
        $sampai = $input['sampai'] ?? now()->toDateString();

        $query = match ($jenis) {
            'pengembalian' => $this->queryPengembalian($dari, $sampai),
            'stok'         => $this->queryStok(),
            default        => $this->queryPeminjaman($dari, $sampai),
        };

        // Pratinjau (DataTables) dan cetak sama-sama dibatasi agar tetap ringan.
        $cetak = $request->boolean('cetak');
        $rows = $query->limit(self::BATAS_CETAK)->get();

        if ($cetak) {
            LogAktivitas::catat("Mencetak laporan {$jenis}");
        }

        return view($cetak ? 'petugas.laporan.cetak' : 'petugas.laporan.index', compact('jenis', 'dari', 'sampai', 'rows'));
    }

    private function queryPeminjaman(string $dari, string $sampai)
    {
        return Peminjaman::query()
            ->join('users', 'users.id_user', '=', 'peminjaman.id_user')
            ->select([
                'peminjaman.id_peminjaman', 'peminjaman.kode_peminjaman', 'users.nama as peminjam',
                'peminjaman.tanggal_pengajuan', 'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_rencana_kembali', 'peminjaman.status',
                DB::raw('(SELECT COALESCE(SUM(d.jumlah), 0) FROM detail_peminjaman d WHERE d.id_peminjaman = peminjaman.id_peminjaman) AS total_alat'),
            ])
            ->whereBetween('peminjaman.tanggal_pengajuan', [$dari, $sampai])
            ->orderByDesc('peminjaman.id_peminjaman');
    }

    private function queryPengembalian(string $dari, string $sampai)
    {
        return Pengembalian::query()
            ->join('peminjaman', 'peminjaman.id_peminjaman', '=', 'pengembalian.id_peminjaman')
            ->join('users as peminjam', 'peminjam.id_user', '=', 'peminjaman.id_user')
            ->leftJoin('users as petugas', 'petugas.id_user', '=', 'pengembalian.id_petugas')
            ->select([
                'pengembalian.id_pengembalian', 'peminjaman.kode_peminjaman', 'peminjam.nama as peminjam',
                'petugas.nama as petugas', 'peminjaman.tanggal_rencana_kembali',
                'pengembalian.tanggal_kembali', 'pengembalian.status',
                DB::raw('fn_hitung_denda(peminjaman.tanggal_rencana_kembali, pengembalian.tanggal_kembali, ' . Pengembalian::TARIF_DENDA . ') AS denda'),
            ])
            ->whereBetween('pengembalian.tanggal_kembali', [$dari, $sampai])
            ->orderByDesc('pengembalian.id_pengembalian');
    }

    private function queryStok()
    {
        return Alat::query()
            ->join('kategori', 'kategori.id_kategori', '=', 'alat.id_kategori')
            ->select([
                'alat.id_alat', 'alat.kode_alat', 'alat.nama_alat', 'kategori.nama_kategori',
                'alat.jumlah_total', 'alat.stok_tersedia', 'alat.lokasi',
                'alat.stok_baik', 'alat.stok_rusak_ringan', 'alat.stok_rusak_berat',
            ])
            ->orderBy('kategori.nama_kategori')->orderBy('alat.nama_alat');
    }
}
