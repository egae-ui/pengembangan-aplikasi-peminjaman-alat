@extends('layouts.app')
@section('title', 'Daftar Alat')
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
    <a href="{{ route('peminjam.peminjaman.create') }}" class="btn">+ Ajukan Peminjaman</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Alat tidak ditemukan.">
        <thead><tr><th>Kode</th><th>Nama alat</th><th>Kategori</th><th>Spesifikasi</th><th>Rincian kondisi</th><th>Stok</th><th class="no-sort"></th></tr></thead>
        <tbody>
        @foreach ($alat as $a)
            <tr>
                <td>{{ $a->kode_alat }}</td>
                <td>{{ $a->nama_alat }}@if ($a->merk)<div class="hint">{{ $a->merk }}</div>@endif</td>
                <td>{{ $a->kategori->nama_kategori }}</td>
                <td>{{ $a->spesifikasi ?: '-' }}</td>
                <td>@include('partials.rincian-kondisi', ['alat' => $a])</td>
                <td>{{ $a->stok_tersedia }}</td>
                <td class="aksi">
                    @if ($a->stok_tersedia > 0)
                        <a href="{{ route('peminjam.peminjaman.create', ['alat' => $a->id_alat]) }}" class="btn btn-sm">Pinjam</a>
                    @else
                        <span class="hint">Tidak tersedia</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
