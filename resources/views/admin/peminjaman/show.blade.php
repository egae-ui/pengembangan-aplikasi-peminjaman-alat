@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
@include('partials.detail-peminjaman', ['peminjaman' => $peminjaman])

@if ($peminjaman->pengembalian)
    <div class="card">
        <h2>Pengembalian</h2>
        <dl class="detail">
            <dt>Tanggal kembali</dt><dd>{{ $peminjaman->pengembalian->tanggal_kembali->format('d/m/Y') }}</dd>
            <dt>Status</dt><dd>@include('partials.status', ['status' => $peminjaman->pengembalian->status])</dd>
            <dt>Petugas</dt><dd>{{ $peminjaman->pengembalian->petugas->nama ?? '-' }}</dd>
        </dl>
    </div>
@endif

<a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline">&laquo; Kembali</a>
@endsection
