@extends('layouts.app')
@section('title', 'Peminjaman Saya')
@section('content')
<div class="toolbar">
    <span></span>
    <a href="{{ route('peminjam.peminjaman.create') }}" class="btn">+ Ajukan Peminjaman</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Anda belum pernah mengajukan peminjaman.">
        <thead><tr><th>Kode</th><th>Tgl pinjam</th><th>Rencana kembali</th><th>Jml alat</th><th>Status</th><th class="no-sort"></th></tr></thead>
        <tbody>
        @foreach ($peminjaman as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_rencana_kembali->format('d/m/Y') }}</td>
                <td>{{ $p->total_alat ?? 0 }}</td>
                <td>@include('partials.status', ['status' => $p->status])</td>
                <td class="aksi"><a href="{{ route('peminjam.peminjaman.show', $p) }}" class="btn btn-outline btn-sm">Detail</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
