@extends('layouts.app')
@section('title', 'Penyerahan Alat')
@section('content')
<p class="hint" style="margin-top:0">Daftar peminjaman yang sudah disetujui. Klik "Serahkan" saat peminjam mengambil alat; stok akan berkurang otomatis.</p>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Tidak ada peminjaman yang siap diserahkan.">
        <thead><tr><th>Kode</th><th>Peminjam</th><th>Tgl pinjam</th><th>Alat</th><th class="no-sort"></th></tr></thead>
        <tbody>
        @foreach ($peminjaman as $p)
            <tr>
                <td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->user->nama }}</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>
                    @foreach ($p->detail as $d)
                        {{ $d->alat->nama_alat }} &times; {{ $d->jumlah }}@if (! $loop->last), @endif
                    @endforeach
                </td>
                <td class="aksi">
                    <form method="POST" action="{{ route('petugas.serah.store', $p) }}" onsubmit="return confirm('Serahkan alat ke peminjam?')">
                        @csrf
                        <button class="btn btn-sm">Serahkan</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
