@extends('layouts.app')
@section('title', 'Edit Pengembalian')
@section('content')
<div class="card">
    <form method="POST" action="{{ route('admin.pengembalian.update', $pengembalian) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="full">
                <label>Kode peminjaman</label>
                <input type="text" value="{{ $pengembalian->peminjaman->kode_peminjaman }}" disabled>
            </div>
            <div>
                <label for="tanggal_kembali">Tanggal kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $pengembalian->tanggal_kembali->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label for="id_petugas">Petugas</label>
                <select id="id_petugas" name="id_petugas">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach ($petugasList as $u)
                        <option value="{{ $u->id_user }}" @selected((string) old('id_petugas', $pengembalian->id_petugas) === (string) $u->id_user)>{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="full">
                <label for="catatan">Catatan</label>
                <textarea id="catatan" name="catatan">{{ old('catatan', $pengembalian->catatan) }}</textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
