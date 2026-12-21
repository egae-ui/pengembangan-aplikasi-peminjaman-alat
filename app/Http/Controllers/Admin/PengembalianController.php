<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user:id_user,nama', 'petugas:id_user,nama'])
            ->when($request->query('status'), fn ($x, $s) => $x->where('status', $s))
            ->orderByDesc('id_pengembalian')
            ->limit(1000)->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        return view('admin.pengembalian.create', [
            'peminjamanList' => Peminjaman::with('user:id_user,nama')->where('status', 'dipinjam')
                ->whereDoesntHave('pengembalian')->orderBy('id_peminjaman')->limit(200)->get(),
            'petugasList'    => User::where('role', 'petugas')->where('status', 'aktif')->orderBy('nama')->get(['id_user', 'nama']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_peminjaman'   => ['required', 'integer', Rule::exists('peminjaman', 'id_peminjaman')->where('status', 'dipinjam'),
                                  Rule::unique('pengembalian', 'id_peminjaman')],
            'tanggal_kembali' => ['required', 'date'],
            'id_petugas'      => ['nullable', 'integer', Rule::exists('users', 'id_user')->where('role', 'petugas')],
            'catatan'         => ['nullable', 'string'],
        ], Pesan::umum(), Pesan::atribut());

        $data['status'] = 'proses';
        $pengembalian = Pengembalian::create($data);
        LogAktivitas::catat("Menambah data pengembalian #{$pengembalian->id_pengembalian}");

        return redirect()->route('admin.pengembalian.index')->with('sukses', 'Data pengembalian berhasil ditambahkan.');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.detail.alat', 'petugas', 'detail.alat']);

        return view('admin.pengembalian.show', compact('pengembalian'));
    }

    public function edit(Pengembalian $pengembalian)
    {
        return view('admin.pengembalian.edit', [
            'pengembalian' => $pengembalian->load('peminjaman'),
            'petugasList'  => User::where('role', 'petugas')->orderBy('nama')->get(['id_user', 'nama']),
        ]);
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        if ($pengembalian->status === 'selesai') {
            return back()->with('error', 'Pengembalian yang sudah selesai tidak bisa diubah karena stok sudah diperbarui.');
        }

        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date'],
            'id_petugas'      => ['nullable', 'integer', Rule::exists('users', 'id_user')->where('role', 'petugas')],
            'catatan'         => ['nullable', 'string'],
        ], Pesan::umum(), Pesan::atribut());

        $pengembalian->update($data);
        LogAktivitas::catat("Mengubah data pengembalian #{$pengembalian->id_pengembalian}");

        return redirect()->route('admin.pengembalian.index')->with('sukses', 'Data pengembalian berhasil diperbarui.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        if ($pengembalian->status === 'selesai') {
            return back()->with('error', 'Pengembalian yang sudah selesai tidak bisa dihapus.');
        }

        $pengembalian->delete();
        LogAktivitas::catat("Menghapus data pengembalian #{$pengembalian->id_pengembalian}");

        return back()->with('sukses', 'Data pengembalian berhasil dihapus.');
    }
}
