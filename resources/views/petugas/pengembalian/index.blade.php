@extends('layouts.app')
@section('title', 'Pengembalian Alat')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="status" onchange="this.form.submit()">
            <option value="proses" @selected($status === 'proses')>Perlu diperiksa</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="semua" @selected($status === 'semua')>Semua</option>
        </select>
    </form>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Tidak ada data pengembalian.">
        <thead><tr><th>Kode peminjaman</th><th>Peminjam</th><th>Rencana kembali</th><th>Tgl kembali</th><th>Status</th><th class="no-sort"></th></tr></thead>
        <tbody>
        @foreach ($pengembalian as $k)
            <tr>
                <td>{{ $k->peminjaman->kode_peminjaman }}</td>
                <td>{{ $k->peminjaman->user->nama }}</td>
                <td>{{ $k->peminjaman->tanggal_rencana_kembali->format('d/m/Y') }}</td>
                <td>{{ $k->tanggal_kembali->format('d/m/Y') }}</td>
                <td>@include('partials.status', ['status' => $k->status])</td>
                <td class="aksi">
                    <a href="{{ route('petugas.pengembalian.show', $k) }}" class="btn btn-sm {{ $k->status === 'proses' ? '' : 'btn-outline' }}">
                        {{ $k->status === 'proses' ? 'Periksa' : 'Detail' }}
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
