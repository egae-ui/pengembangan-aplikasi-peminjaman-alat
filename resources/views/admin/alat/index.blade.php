@extends('layouts.app')
@section('title', 'Alat')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected((string) request('kategori') === (string) $k->id_kategori)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Terapkan</button>
    </form>
    <a href="{{ route('admin.alat.create') }}" class="btn">+ Tambah Alat</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Data tidak ditemukan." data-export>
        <thead><tr><th>Kode</th><th>Nama alat</th><th>Kategori</th><th>Lokasi</th><th>Stok</th><th>Dipinjam</th><th>Rincian kondisi</th><th class="no-sort">Aksi</th></tr></thead>
        <tbody>
        @foreach ($alat as $a)
            <tr>
                <td>{{ $a->kode_alat }}</td>
                <td><strong>{{ $a->nama_alat }}</strong>@if ($a->merk)<div class="hint">{{ $a->merk }}</div>@endif</td>
                <td>{{ $a->kategori->nama_kategori }}</td>
                <td>{{ $a->lokasi ?? '-' }}</td>
                <td><strong>{{ $a->stok_tersedia }}</strong> / {{ $a->jumlah_total }}</td>
                <td>@if ($a->dipinjam)<span class="badge badge-dipinjam">{{ $a->dipinjam }} unit</span>@else 0 @endif</td>
                <td>@include('partials.rincian-kondisi', ['alat' => $a])</td>
                <td class="aksi">
                    <a href="{{ route('admin.alat.edit', $a) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.alat.destroy', $a) }}" onsubmit="return confirm('Hapus alat ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => true])
@endsection
