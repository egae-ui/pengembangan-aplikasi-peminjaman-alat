<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\PeminjamanService;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::where('id_user', Auth::id())
            ->withSum('detail as total_alat', 'jumlah')
            ->orderByDesc('id_peminjaman')
            ->limit(1000)->get();

        return view('peminjam.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('peminjam.peminjaman.create', [
            'alatList' => Alat::where('stok_tersedia', '>', 0)
                ->orderBy('nama_alat')->limit(500)->get(['id_alat', 'kode_alat', 'nama_alat', 'stok_tersedia']),
        ]);
    }

    public function store(Request $request, PeminjamanService $service)
    {
        $data = $request->validate([
            'tanggal_pinjam'          => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan'               => ['required', 'string', 'max:1000'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.id_alat'         => ['required', 'integer'],
            'items.*.jumlah'          => ['required', 'integer', 'min:1'],
        ], Pesan::umum(), Pesan::atribut());

        $peminjaman = $service->ajukan(Auth::id(), $data, $data['items']);

        return redirect()->route('peminjam.peminjaman.show', $peminjaman)
            ->with('sukses', "Pengajuan {$peminjaman->kode_peminjaman} berhasil dikirim. Tunggu persetujuan petugas.");
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->pastikanMilikSendiri($peminjaman);
        $peminjaman->load(['detail.alat', 'persetujuan', 'pengembalian.detail.alat', 'pengembalian.peminjaman']);

        return view('peminjam.peminjaman.show', compact('peminjaman'));
    }

    public function batal(Peminjaman $peminjaman)
    {
        $this->pastikanMilikSendiri($peminjaman);

        $diubah = Peminjaman::where('id_peminjaman', $peminjaman->id_peminjaman)
            ->where('status', 'diajukan')
            ->update(['status' => 'dibatalkan']);

        if (! $diubah) {
            return back()->with('error', 'Pengajuan hanya bisa dibatalkan selama statusnya masih diajukan.');
        }

        LogAktivitas::catat("Membatalkan peminjaman {$peminjaman->kode_peminjaman}");

        return back()->with('sukses', 'Pengajuan berhasil dibatalkan.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $this->pastikanMilikSendiri($peminjaman);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Hanya peminjaman berstatus dipinjam yang bisa dikembalikan.');
        }
        if ($peminjaman->pengembalian()->exists()) {
            return back()->with('error', 'Pengembalian untuk peminjaman ini sudah diajukan.');
        }

        Pengembalian::create([
            'id_peminjaman'   => $peminjaman->id_peminjaman,
            'tanggal_kembali' => now()->toDateString(),
            'status'          => 'proses',
        ]);

        LogAktivitas::catat("Mengajukan pengembalian {$peminjaman->kode_peminjaman}");

        return back()->with('sukses', 'Pengembalian diajukan. Serahkan alat ke petugas untuk diperiksa.');
    }

    private function pastikanMilikSendiri(Peminjaman $peminjaman): void
    {
        abort_unless((int) $peminjaman->id_user === (int) Auth::id(), 403, 'Ini bukan data peminjaman Anda.');
    }
}
