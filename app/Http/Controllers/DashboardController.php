<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $statusPeminjaman = Peminjaman::selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin', [
            'totalUser'         => User::count(),
            'totalAlat'         => Alat::count(),
            'statusPeminjaman'  => $statusPeminjaman,
            'pengembalianProses' => Pengembalian::where('status', 'proses')->count(),
        ]);
    }

    public function petugas()
    {
        return view('dashboard.petugas', [
            'menungguPersetujuan' => Peminjaman::where('status', 'diajukan')->count(),
            'siapDiserahkan'      => Peminjaman::where('status', 'disetujui')->count(),
            'pengembalianProses'  => Pengembalian::where('status', 'proses')->count(),
            'terbaru'             => Peminjaman::with('user:id_user,nama')->where('status', 'diajukan')
                                        ->orderBy('id_peminjaman')->limit(5)->get(),
        ]);
    }

    public function peminjam()
    {
        $idUser = Auth::id();

        return view('dashboard.peminjam', [
            'status' => Peminjaman::where('id_user', $idUser)->selectRaw('status, COUNT(*) AS total')
                            ->groupBy('status')->pluck('total', 'status'),
            'terbaru' => Peminjaman::where('id_user', $idUser)->orderByDesc('id_peminjaman')->limit(5)->get(),
        ]);
    }
}
