@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('content')
<div class="card">
    <form method="POST" action="{{ route('admin.peminjaman.store') }}">
        @csrf
        <div class="form-grid">
            <div class="full">
                <label for="id_user">Peminjam</label>
                <select id="id_user" name="id_user" data-cari required>
                    <option value="">-- Pilih peminjam --</option>
                    @foreach ($peminjamList as $u)
                        <option value="{{ $u->id_user }}" @selected((string) old('id_user') === (string) $u->id_user)>{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal_pinjam">Tanggal pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required>
            </div>
            <div>
                <label for="tanggal_rencana_kembali">Tanggal rencana kembali</label>
                <input type="date" id="tanggal_rencana_kembali" name="tanggal_rencana_kembali" value="{{ old('tanggal_rencana_kembali') }}" required>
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
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
