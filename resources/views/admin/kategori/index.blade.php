@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="toolbar">
    <span></span>
    <a href="{{ route('admin.kategori.create') }}" class="btn">+ Tambah Kategori</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Belum ada kategori.">
        <thead><tr><th>Nama kategori</th><th>Keterangan</th><th>Jumlah alat</th><th class="no-sort">Aksi</th></tr></thead>
        <tbody>
        @foreach ($kategori as $k)
            <tr>
                <td>{{ $k->nama_kategori }}</td>
                <td>{{ $k->keterangan ?? '-' }}</td>
                <td>{{ $k->alat_count }}</td>
                <td class="aksi">
                    <a href="{{ route('admin.kategori.edit', $k) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
