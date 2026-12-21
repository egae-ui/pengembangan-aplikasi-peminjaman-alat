<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $alat = Alat::with('kategori:id_kategori,nama_kategori')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama_alat', 'like', "%{$q}%")->orWhere('merk', 'like', "%{$q}%")))
            ->when($request->query('kategori'), fn ($x, $k) => $x->where('id_kategori', $k))
            ->orderBy('nama_alat')
            ->limit(1000)->get();

        return view('peminjam.alat.index', [
            'alat'     => $alat,
            'q'        => $q,
            'kategori' => Kategori::orderBy('nama_kategori')->get(['id_kategori', 'nama_kategori']),
        ]);
    }
}
