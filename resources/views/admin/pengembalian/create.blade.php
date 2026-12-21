@extends('layouts.app')
@section('title', 'Tambah Pengembalian')
@section('content')
<div class="card">
    <form method="POST" action="{{ route('admin.pengembalian.store') }}">
        @csrf
        <div class="form-grid">
            <div class="full">
                <label for="id_peminjaman">Peminjaman (status dipinjam)</label>
                <select id="id_peminjaman" name="id_peminjaman" required>
                    <option value="">-- Pilih peminjaman --</option>
                    @foreach ($peminjamanList as $p)
                        <option value="{{ $p->id_peminjaman }}" @selected((string) old('id_peminjaman') === (string) $p->id_peminjaman)>
                            {{ $p->kode_peminjaman }} - {{ $p->user->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal_kembali">Tanggal kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', now()->toDateString()) }}" required>
            </div>
            <div>
                <label for="id_petugas">Petugas (opsional)</label>
                <select id="id_petugas" name="id_petugas">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach ($petugasList as $u)
                        <option value="{{ $u->id_user }}" @selected((string) old('id_petugas') === (string) $u->id_user)>{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="full">
                <label for="catatan">Catatan</label>
                <textarea id="catatan" name="catatan">{{ old('catatan') }}</textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
