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
        $pengembalian->load(['peminjaman.user', 'peminjaman.detail.alat', 'detail', 'petugas']);

        return view('petugas.pengembalian.show', [
            'pengembalian' => $pengembalian,
            'detailLama'   => $pengembalian->detail->groupBy('id_alat'),
        ]);
    }

    /** Simpan hasil pemeriksaan fisik lalu selesaikan pengembalian lewat stored procedure. */
    public function selesai(Request $request, Pengembalian $pengembalian)
    {
        $request->validate([
            'items'                       => ['required', 'array'],
            'items.*.baik'                => ['required', 'integer', 'min:0'],
            'items.*.rusak_ringan'        => ['required', 'integer', 'min:0'],
            'items.*.rusak_berat'         => ['required', 'integer', 'min:0'],
            'items.*.hilang'              => ['required', 'integer', 'min:0'],
            'items.*.keterangan'          => ['nullable', 'string', 'max:500'],
            'catatan'                     => ['nullable', 'string'],
        ], Pesan::umum(), Pesan::atribut());

        if ($pengembalian->status !== 'proses') {
            return back()->with('error', 'Pengembalian ini sudah selesai.');
        }

        $pengembalian->load('peminjaman.detail.alat');

        // Susun baris dari alat yang dipinjam, bukan dari id yang dikirim browser
        $baris = [];
        foreach ($pengembalian->peminjaman->detail as $d) {
            $in = $request->input("items.{$d->id_alat}");

            if (! $in) {
                throw ValidationException::withMessages(['items' => "Data {$d->alat->nama_alat} belum diisi."]);
            }
            $jumlah = [];
            foreach (['baik', 'rusak_ringan', 'rusak_berat', 'hilang'] as $k) {
                $jumlah[$k] = (int) $in[$k];
            }
            if (array_sum($jumlah) !== (int) $d->jumlah) {
                throw ValidationException::withMessages([
                    'items' => "Total kondisi {$d->alat->nama_alat} harus sama dengan jumlah dipinjam ({$d->jumlah}).",
                ]);
            }

            // Satu baris untuk tiap kondisi yang ada unitnya
            foreach (array_filter($jumlah) as $kondisi => $n) {
                $baris[] = [
                    'id_pengembalian'     => $pengembalian->id_pengembalian,
                    'id_alat'             => $d->id_alat,
                    'jumlah_dikembalikan' => $n,
                    'kondisi_alat'        => $kondisi,
                    'keterangan'          => $in['keterangan'] ?? null,
                ];
            }
        }

        // Langkah 1: simpan rincian pemeriksaan (transaksi)
        DB::transaction(function () use ($pengembalian, $baris, $request) {
            DetailPengembalian::where('id_pengembalian', $pengembalian->id_pengembalian)->delete();
            DetailPengembalian::insert($baris);
            $pengembalian->update(['catatan' => $request->input('catatan'), 'id_petugas' => auth()->id()]);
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
}
