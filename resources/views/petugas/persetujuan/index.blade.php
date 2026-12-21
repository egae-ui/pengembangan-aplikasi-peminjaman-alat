@extends('layouts.app')
@section('title', 'Persetujuan Peminjaman')
@section('content')
<div class="card table-wrap">
    <table class="data-table" data-kosong="Tidak ada pengajuan yang menunggu persetujuan.">
        <thead><tr><th>Kode</th><th>Peminjam</th><th>Diajukan</th><th>Tgl pinjam</th><th>Rencana kembali</th><th>Jml alat</th><th class="no-sort"></th></tr></thead>
        <tbody>
        @foreach ($peminjaman as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->user->nama }}</td>
                <td>{{ $p->tanggal_pengajuan->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_rencana_kembali->format('d/m/Y') }}</td>
                <td>{{ $p->total_alat ?? 0 }}</td>
                <td class="aksi"><a href="{{ route('petugas.persetujuan.show', $p) }}" class="btn btn-sm">Periksa</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
