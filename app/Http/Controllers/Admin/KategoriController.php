<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('alat')->orderBy('nama_kategori')->limit(1000)->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        $kategori = Kategori::create($this->validated($request));
        LogAktivitas::catat("Menambah kategori {$kategori->nama_kategori}");

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validated($request));
        LogAktivitas::catat("Mengubah kategori {$kategori->nama_kategori}");

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        try {
            $kategori->delete();
            LogAktivitas::catat("Menghapus kategori {$kategori->nama_kategori}");

            return back()->with('sukses', 'Kategori berhasil dihapus.');
        } catch (QueryException $e) {
            if (! Pesan::masihDipakai($e)) {
                throw $e;
            }

            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh data alat.');
        }
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'keterangan'    => ['nullable', 'string'],
        ], Pesan::umum(), Pesan::atribut());
    }
}
