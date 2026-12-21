@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('content')
<div class="card">
    <form method="POST" action="{{ route('admin.peminjaman.update', $peminjaman) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div>
                <label>Kode</label>
                <input type="text" value="{{ $peminjaman->kode_peminjaman }}" disabled>
            </div>
            <div>
                <label>Peminjam</label>
                <input type="text" value="{{ $peminjaman->user->nama }}" disabled>
            </div>
            <div>
                <label for="tanggal_pinjam">Tanggal pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label for="tanggal_rencana_kembali">Tanggal rencana kembali</label>
                <input type="date" id="tanggal_rencana_kembali" name="tanggal_rencana_kembali" value="{{ old('tanggal_rencana_kembali', $peminjaman->tanggal_rencana_kembali->format('Y-m-d')) }}" required>
            </div>
            <div class="full">
                <label for="status">Status</label>
                @if ($bisaStatus)
                    <select id="status" name="status" required>
                        @foreach ($statusBebas as $s)
                            <option value="{{ $s }}" @selected(old('status', $peminjaman->status) === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" value="{{ ucfirst($peminjaman->status) }}" disabled>
                    <div class="hint">Status "dipinjam" dan "selesai" diatur lewat proses penyerahan dan pengembalian agar stok tetap benar.</div>
                @endif
            </div>
            <div class="full">
                <label for="keperluan">Keperluan</label>
                <textarea id="keperluan" name="keperluan" required>{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
