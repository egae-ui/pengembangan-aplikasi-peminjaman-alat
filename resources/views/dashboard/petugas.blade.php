@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="stats">
    <div class="stat"><div class="angka">{{ $menungguPersetujuan }}</div><div class="label">Menunggu persetujuan</div></div>
    <div class="stat"><div class="angka">{{ $siapDiserahkan }}</div><div class="label">Siap diserahkan</div></div>
    <div class="stat"><div class="angka">{{ $pengembalianProses }}</div><div class="label">Pengembalian perlu dicek</div></div>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Peminjam</th><th>Tanggal pinjam</th><th></th></tr></thead>
        <tbody>
        @forelse ($terbaru as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->user->nama }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td class="aksi"><a class="btn btn-sm" href="{{ route('petugas.persetujuan.show', $p) }}">Periksa</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="kosong">Tidak ada pengajuan yang menunggu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
