<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $alat = Alat::with('kategori:id_kategori,nama_kategori')
            ->withSum(['detailPeminjaman as dipinjam' => fn ($d) => $d->whereHas('peminjaman', fn ($p) => $p->where('status', 'dipinjam'))], 'jumlah')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama_alat', 'like', "%{$q}%")->orWhere('kode_alat', 'like', "%{$q}%")))
            ->when($request->query('kategori'), fn ($x, $k) => $x->where('id_kategori', $k))
            ->orderBy('nama_alat')
            ->limit(1000)->get();

        return view('admin.alat.index', [
            'alat'     => $alat,
            'q'        => $q,
            'kategori' => Kategori::orderBy('nama_kategori')->get(['id_kategori', 'nama_kategori']),
        ]);
    }

    public function create()
    {
        return view('admin.alat.form', [
            'alat'     => new Alat(),
            'dipinjam' => 0,
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $alat = Alat::create($data);
        LogAktivitas::catat("Menambah alat {$alat->kode_alat}");

        return redirect()->route('admin.alat.index')->with('sukses', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.form', [
            'alat'     => $alat,
            'dipinjam' => $this->sedangDipinjam($alat),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $this->validated($request, $alat);
        $alat->update($data);
        LogAktivitas::catat("Mengubah alat {$alat->kode_alat}");

        return redirect()->route('admin.alat.index')->with('sukses', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        try {
            $alat->delete();
            LogAktivitas::catat("Menghapus alat {$alat->kode_alat}");

            return back()->with('sukses', 'Alat berhasil dihapus.');
        } catch (QueryException $e) {
            if (! Pesan::masihDipakai($e)) {
                throw $e;
            }

            return back()->with('error', 'Alat tidak bisa dihapus karena sudah tercatat di data peminjaman.');
        }
    }

    private function validated(Request $request, ?Alat $alat = null): array
    {
        $data = $request->validate([
            'id_kategori'   => ['required', 'integer', Rule::exists('kategori', 'id_kategori')],
            'kode_alat'     => ['required', 'string', 'max:30', Rule::unique('alat', 'kode_alat')->ignore($alat?->id_alat, 'id_alat')],
            'nama_alat'     => ['required', 'string', 'max:100'],
            'merk'          => ['nullable', 'string', 'max:100'],
            'spesifikasi'   => ['nullable', 'string'],
            'stok_baik'         => ['required', 'integer', 'min:0'],
            'stok_rusak_ringan' => ['required', 'integer', 'min:0'],
            'stok_rusak_berat'  => ['required', 'integer', 'min:0'],
            'lokasi'        => ['nullable', 'string', 'max:100'],
        ], Pesan::umum(), Pesan::atribut());

        $rinci = [
            'baik'         => (int) $data['stok_baik'],
            'rusak_ringan' => (int) $data['stok_rusak_ringan'],
            'rusak_berat'  => (int) $data['stok_rusak_berat'],
        ];
        $data['stok_tersedia'] = array_sum($rinci);
        $data['jumlah_total']  = $data['stok_tersedia'] + ($alat ? $this->sedangDipinjam($alat) : 0);
        // Kolom kondisi lama diisi kondisi terbanyak
        $data['kondisi'] = array_search(max($rinci), $rinci);

        return $data;
    }

    private function sedangDipinjam(Alat $alat): int
    {
        return (int) $alat->detailPeminjaman()
            ->whereHas('peminjaman', fn ($p) => $p->where('status', 'dipinjam'))
            ->sum('jumlah');
    }
}
