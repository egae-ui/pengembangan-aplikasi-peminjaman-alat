<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\PeminjamanService;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    /** Status yang aman diubah manual (tidak memengaruhi stok). */
    private const STATUS_BEBAS = ['diajukan', 'disetujui', 'ditolak', 'dibatalkan'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $peminjaman = Peminjaman::with('user:id_user,nama')
            ->withSum('detail as total_alat', 'jumlah')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('kode_peminjaman', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$q}%"))))
            ->when($request->query('status'), fn ($x, $s) => $x->where('status', $s))
            ->orderByDesc('id_peminjaman')
            ->limit(1000)->get();

        return view('admin.peminjaman.index', compact('peminjaman', 'q'));
    }

    public function create()
    {
        return view('admin.peminjaman.create', [
            'peminjamList' => User::where('role', 'peminjam')->where('status', 'aktif')->orderBy('nama')->get(['id_user', 'nama']),
            'alatList'     => $this->alatTersedia(),
        ]);
    }

    public function store(Request $request, PeminjamanService $service)
    {
        $data = $request->validate([
            'id_user'                 => ['required', 'integer', Rule::exists('users', 'id_user')->where('role', 'peminjam')],
            'tanggal_pinjam'          => ['required', 'date'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan'               => ['required', 'string', 'max:1000'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.id_alat'         => ['required', 'integer'],
            'items.*.jumlah'          => ['required', 'integer', 'min:1'],
            'items.*.kondisi'         => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'items.*.keterangan'      => ['nullable', 'string', 'max:500'],
        ], Pesan::umum(), Pesan::atribut());

        $service->ajukan((int) $data['id_user'], $data, $data['items']);

        return redirect()->route('admin.peminjaman.index')->with('sukses', 'Data peminjaman berhasil ditambahkan.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'detail.alat', 'persetujuan.admin', 'pengembalian.petugas']);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.edit', [
            'peminjaman'  => $peminjaman->load('user'),
            'bisaStatus'  => in_array($peminjaman->status, self::STATUS_BEBAS, true),
            'statusBebas' => self::STATUS_BEBAS,
        ]);
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $bisaStatus = in_array($peminjaman->status, self::STATUS_BEBAS, true);

        $data = $request->validate([
            'tanggal_pinjam'          => ['required', 'date'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan'               => ['required', 'string', 'max:1000'],
            'status'                  => [$bisaStatus ? 'required' : 'nullable', Rule::in(self::STATUS_BEBAS)],
        ], Pesan::umum(), Pesan::atribut());

        if (! $bisaStatus) {
            unset($data['status']);
        }

        $peminjaman->update($data);
        LogAktivitas::catat("Mengubah data peminjaman {$peminjaman->kode_peminjaman}");

        return redirect()->route('admin.peminjaman.index')->with('sukses', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam') {
            return back()->with('error', 'Peminjaman yang sedang berjalan tidak bisa dihapus. Selesaikan pengembaliannya dulu.');
        }

        $peminjaman->delete(); // detail, persetujuan, dan pengembalian ikut terhapus (ON DELETE CASCADE)
        LogAktivitas::catat("Menghapus data peminjaman {$peminjaman->kode_peminjaman}");

        return back()->with('sukses', 'Data peminjaman berhasil dihapus.');
    }

    private function alatTersedia()
    {
        return Alat::where('stok_tersedia', '>', 0)
            ->orderBy('nama_alat')->limit(500)->get(['id_alat', 'kode_alat', 'nama_alat', 'stok_tersedia', 'stok_baik', 'stok_rusak_ringan', 'stok_rusak_berat']);
    }
}
