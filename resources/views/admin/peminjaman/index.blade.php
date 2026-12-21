@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['diajukan','disetujui','ditolak','dipinjam','selesai','dibatalkan'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Terapkan</button>
    </form>
    <a href="{{ route('admin.peminjaman.create') }}" class="btn">+ Tambah Peminjaman</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Data tidak ditemukan." data-export>
        <thead><tr><th>Kode</th><th>Peminjam</th><th>Tgl pinjam</th><th>Rencana kembali</th><th>Jml alat</th><th>Status</th><th class="no-sort">Aksi</th></tr></thead>
        <tbody>
        @foreach ($peminjaman as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->user->nama }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_rencana_kembali->format('d/m/Y') }}</td>
                <td>{{ $p->total_alat ?? 0 }}</td>
                <td>@include('partials.status', ['status' => $p->status])</td>
                <td class="aksi">
                    <a href="{{ route('admin.peminjaman.show', $p) }}" class="btn btn-outline btn-sm">Detail</a>
                    <a href="{{ route('admin.peminjaman.edit', $p) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.peminjaman.destroy', $p) }}" onsubmit="return confirm('Hapus data peminjaman ini?')">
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
