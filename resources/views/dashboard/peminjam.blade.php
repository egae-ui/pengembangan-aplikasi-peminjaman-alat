@extends('layouts.app')
@section('title', 'Dashboard Peminjam')
@section('content')
<div class="stats">
    <div class="stat"><div class="angka">{{ $status['diajukan'] ?? 0 }}</div><div class="label">Menunggu persetujuan</div></div>
    <div class="stat"><div class="angka">{{ $status['disetujui'] ?? 0 }}</div><div class="label">Disetujui, belum diambil</div></div>
    <div class="stat"><div class="angka">{{ $status['dipinjam'] ?? 0 }}</div><div class="label">Sedang dipinjam</div></div>
    <div class="stat"><div class="angka">{{ $status['selesai'] ?? 0 }}</div><div class="label">Selesai</div></div>
</div>

<div class="toolbar">
    <h2 style="margin:0;font-size:16px;color:var(--g800)">Peminjaman terbaru</h2>
    <a href="{{ route('peminjam.peminjaman.create') }}" class="btn">+ Ajukan Peminjaman</a>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Tanggal pinjam</th><th>Rencana kembali</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($terbaru as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_rencana_kembali->format('d/m/Y') }}</td>
                <td>@include('partials.status', ['status' => $p->status])</td>
                <td class="aksi"><a class="btn btn-outline btn-sm" href="{{ route('peminjam.peminjaman.show', $p) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="kosong">Belum ada peminjaman.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
