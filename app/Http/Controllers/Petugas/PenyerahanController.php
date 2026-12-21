<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenyerahanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user:id_user,nama')
            ->with('detail.alat:id_alat,nama_alat')
            ->where('status', 'disetujui')
            ->orderBy('id_peminjaman')
            ->limit(1000)->get();

        return view('petugas.serah.index', compact('peminjaman'));
    }

    /**
     * Penyerahan alat: status disetujui -> dipinjam.
     * Stok berkurang otomatis lewat trigger, dibungkus transaksi di stored procedure.
     */
    public function serah(Request $request, Peminjaman $peminjaman)
    {
        try {
            DB::statement('CALL sp_serahkan_alat(?, ?, ?)', [$peminjaman->id_peminjaman, auth()->id(), $request->ip()]);
        } catch (QueryException $e) {
            return back()->with('error', Pesan::dariDb($e));
        }

        return back()->with('sukses', "Alat untuk {$peminjaman->kode_peminjaman} berhasil diserahkan. Stok sudah diperbarui.");
    }
}
