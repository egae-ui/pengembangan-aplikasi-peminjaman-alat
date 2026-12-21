@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="stats">
    <div class="stat"><div class="angka">{{ $totalUser }}</div><div class="label">Pengguna</div></div>
    <div class="stat"><div class="angka">{{ $totalAlat }}</div><div class="label">Jenis alat</div></div>
    <div class="stat"><div class="angka">{{ $statusPeminjaman->sum() }}</div><div class="label">Total peminjaman</div></div>
    <div class="stat"><div class="angka">{{ $statusPeminjaman['dipinjam'] ?? 0 }}</div><div class="label">Sedang dipinjam</div></div>
    <div class="stat"><div class="angka">{{ $pengembalianProses }}</div><div class="label">Pengembalian diproses</div></div>
</div>

<div class="card">
    <h2>Peminjaman menurut status</h2>
    <table>
        <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
        <tbody>
        @foreach (['diajukan','disetujui','ditolak','dipinjam','selesai','dibatalkan'] as $s)
            <tr><td>@include('partials.status', ['status' => $s])</td><td>{{ $statusPeminjaman[$s] ?? 0 }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
