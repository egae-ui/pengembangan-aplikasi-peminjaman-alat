@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('content')
<div class="card">
    <form method="POST" action="{{ route('peminjam.peminjaman.store') }}">
        @csrf
        <div class="form-grid">
            <div>
                <label for="tanggal_pinjam">Tanggal pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" min="{{ now()->toDateString() }}" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required>
            </div>
            <div>
                <label for="tanggal_rencana_kembali">Tanggal rencana kembali</label>
                <input type="date" id="tanggal_rencana_kembali" name="tanggal_rencana_kembali" min="{{ now()->toDateString() }}" value="{{ old('tanggal_rencana_kembali') }}" required>
                <div class="hint">Terlambat mengembalikan dikenakan denda Rp {{ number_format(\App\Models\Pengembalian::TARIF_DENDA, 0, ',', '.') }} per hari.</div>
            </div>
            <div class="full">
                <label for="keperluan">Keperluan</label>
                <textarea id="keperluan" name="keperluan" required>{{ old('keperluan') }}</textarea>
            </div>
            <div class="full">
                <label>Alat yang dipinjam</label>
                @include('partials.item-alat', ['alatList' => $alatList])
            </div>
        </div>

        <div class="form-actions">
            <button class="btn">Kirim Pengajuan</button>
            <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
