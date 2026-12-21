@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
@include('partials.detail-peminjaman', ['peminjaman' => $peminjaman])

@if ($peminjaman->pengembalian)
    @include('partials.detail-pengembalian', ['pengembalian' => $peminjaman->pengembalian])
@endif

<div class="form-actions" style="margin-top:0">
    @if ($peminjaman->status === 'diajukan')
        <form method="POST" action="{{ route('peminjam.peminjaman.batal', $peminjaman) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
            @csrf
            <button class="btn btn-danger">Batalkan Pengajuan</button>
        </form>
    @endif

    @if ($peminjaman->status === 'dipinjam' && ! $peminjaman->pengembalian)
        <form method="POST" action="{{ route('peminjam.peminjaman.kembali', $peminjaman) }}" onsubmit="return confirm('Ajukan pengembalian alat sekarang?')">
            @csrf
            <button class="btn">Ajukan Pengembalian</button>
        </form>
    @endif

    <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline">&laquo; Kembali</a>
</div>
@endsection
