@extends('layouts.app')
@section('title', 'Periksa Pengajuan')
@section('content')
@include('partials.detail-peminjaman', ['peminjaman' => $peminjaman])

<div class="card table-wrap">
    <table>
        <thead><tr><th>Alat</th><th>Diminta</th><th>Stok tersedia</th><th>Stok per kondisi</th></tr></thead>
        <tbody>
        @foreach ($peminjaman->detail as $d)
            <tr>
                <td>{{ $d->alat->nama_alat }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>@if ($d->jumlah > $d->alat->stok_tersedia)<span class="denda">{{ $d->alat->stok_tersedia }} (kurang)</span>@else {{ $d->alat->stok_tersedia }} @endif</td>
                <td>@include('partials.rincian-kondisi', ['alat' => $d->alat])</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@if ($peminjaman->status === 'diajukan')
    <div class="card">
        <h2>Keputusan</h2>
        <form method="POST" action="{{ route('petugas.persetujuan.store', $peminjaman) }}">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="keputusan">Keputusan</label>
                    <select id="keputusan" name="keputusan" required>
                        <option value="">-- Pilih --</option>
                        <option value="disetujui" @selected(old('keputusan') === 'disetujui')>Setujui</option>
                        <option value="ditolak" @selected(old('keputusan') === 'ditolak')>Tolak</option>
                    </select>
                </div>
                <div class="full">
                    <label for="catatan">Catatan</label>
                    <textarea id="catatan" name="catatan" placeholder="Wajib diisi jika ditolak">{{ old('catatan') }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn">Simpan Keputusan</button>
                <a href="{{ route('petugas.persetujuan.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </div>
@else
    <a href="{{ route('petugas.persetujuan.index') }}" class="btn btn-outline">&laquo; Kembali</a>
@endif
@endsection
