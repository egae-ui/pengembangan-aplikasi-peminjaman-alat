@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="card">
    <form method="GET" class="filter" style="align-items:flex-end">
        <div>
            <label for="jenis">Jenis laporan</label>
            <select id="jenis" name="jenis">
                <option value="peminjaman" @selected($jenis === 'peminjaman')>Laporan Peminjaman</option>
                <option value="pengembalian" @selected($jenis === 'pengembalian')>Laporan Pengembalian</option>
                <option value="stok" @selected($jenis === 'stok')>Laporan Stok / Kondisi Alat</option>
            </select>
        </div>
        <div>
            <label for="dari">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}">
        </div>
        <div>
            <label for="sampai">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}">
        </div>
        <button class="btn">Tampilkan</button>
        <button class="btn btn-outline" name="cetak" value="1" formtarget="_blank">Cetak / PDF</button>
    </form>
    @if ($jenis === 'stok')
        <div class="hint">Laporan stok menampilkan kondisi saat ini, rentang tanggal tidak berlaku.</div>
    @endif
</div>

<div class="card table-wrap">
    @include('petugas.laporan._tabel')
</div>
@include('partials.datatable', ['export' => true])
@endsection
