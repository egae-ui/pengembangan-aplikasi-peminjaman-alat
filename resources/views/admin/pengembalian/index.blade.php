@extends('layouts.app')
@section('title', 'Data Pengembalian')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['proses', 'selesai'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Filter</button>
    </form>
    <a href="{{ route('admin.pengembalian.create') }}" class="btn">+ Tambah Pengembalian</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Belum ada data pengembalian." data-export>
        <thead><tr><th>Kode peminjaman</th><th>Peminjam</th><th>Tgl kembali</th><th>Petugas</th><th>Denda</th><th>Status</th><th class="no-sort">Aksi</th></tr></thead>
        <tbody>
        @foreach ($pengembalian as $k)
            <tr>
                <td>{{ $k->peminjaman->kode_peminjaman }}</td>
                <td>{{ $k->peminjaman->user->nama }}</td>
                <td>{{ $k->tanggal_kembali->format('d/m/Y') }}</td>
                <td>{{ $k->petugas->nama ?? '-' }}</td>
                <td>@if ($k->denda() > 0)<span class="denda">Rp {{ number_format($k->denda(), 0, ',', '.') }}</span>@else - @endif</td>
                <td>@include('partials.status', ['status' => $k->status])</td>
                <td class="aksi">
                    <a href="{{ route('admin.pengembalian.show', $k) }}" class="btn btn-outline btn-sm">Detail</a>
                    @if ($k->status === 'proses')
                        <a href="{{ route('admin.pengembalian.edit', $k) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.pengembalian.destroy', $k) }}" onsubmit="return confirm('Hapus data pengembalian ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => true])
@endsection
