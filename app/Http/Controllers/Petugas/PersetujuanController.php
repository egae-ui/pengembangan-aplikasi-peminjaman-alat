<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Persetujuan;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PersetujuanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user:id_user,nama')
            ->withSum('detail as total_alat', 'jumlah')
            ->where('status', 'diajukan')
            ->orderBy('id_peminjaman')
            ->limit(1000)->get();

        return view('petugas.persetujuan.index', compact('peminjaman'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'detail.alat', 'persetujuan.admin']);

        return view('petugas.persetujuan.show', compact('peminjaman'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan'   => ['required_if:keputusan,ditolak', 'nullable', 'string', 'max:1000'],
        ], Pesan::umum(), Pesan::atribut());

        DB::transaction(function () use ($peminjaman, $data) {
            $p = Peminjaman::with('detail.alat')->lockForUpdate()->findOrFail($peminjaman->id_peminjaman);

            if ($p->status !== 'diajukan') {
                throw ValidationException::withMessages(['keputusan' => 'Peminjaman ini sudah diproses sebelumnya.']);
            }

            if ($data['keputusan'] === 'disetujui') {
                foreach ($p->detail as $d) {
                    if ($d->jumlah > $d->alat->stok_tersedia) {
                        throw ValidationException::withMessages([
                            'keputusan' => "Stok {$d->alat->nama_alat} tidak mencukupi (tersedia {$d->alat->stok_tersedia}, diminta {$d->jumlah}).",
                        ]);
                    }
                }
            }

            Persetujuan::create([
                'id_peminjaman'       => $p->id_peminjaman,
                'id_admin'            => auth()->id(), // id_user petugas yang memproses
                'tanggal_persetujuan' => now(),
                'keputusan'           => $data['keputusan'],
                'catatan'             => $data['catatan'] ?? null,
            ]);

            $p->update(['status' => $data['keputusan']]);

            LogAktivitas::catat("Peminjaman {$p->kode_peminjaman} {$data['keputusan']}");
        });

        return redirect()->route('petugas.persetujuan.index')
            ->with('sukses', 'Keputusan berhasil disimpan: ' . $data['keputusan'] . '.');
    }
}
