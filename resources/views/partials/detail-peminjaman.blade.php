<div class="card">
    <h2>{{ $peminjaman->kode_peminjaman }} @include('partials.status', ['status' => $peminjaman->status])</h2>
    <dl class="detail">
        @if ($peminjaman->relationLoaded('user') && $peminjaman->user)
            <dt>Peminjam</dt><dd>{{ $peminjaman->user->nama }}</dd>
        @endif
        <dt>Tanggal pengajuan</dt><dd>{{ $peminjaman->tanggal_pengajuan->format('d/m/Y') }}</dd>
        <dt>Tanggal pinjam</dt><dd>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</dd>
        <dt>Rencana kembali</dt><dd>{{ $peminjaman->tanggal_rencana_kembali->format('d/m/Y') }}</dd>
        <dt>Keperluan</dt><dd>{{ $peminjaman->keperluan }}</dd>
        @if ($peminjaman->persetujuan)
            <dt>Keputusan</dt>
            <dd>{{ ucfirst($peminjaman->persetujuan->keputusan) }}
                @if ($peminjaman->persetujuan->tanggal_persetujuan) pada {{ $peminjaman->persetujuan->tanggal_persetujuan->format('d/m/Y H:i') }} @endif
            </dd>
            @if ($peminjaman->persetujuan->catatan)
                <dt>Catatan petugas</dt><dd>{{ $peminjaman->persetujuan->catatan }}</dd>
            @endif
        @endif
    </dl>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Alat</th><th>Jumlah</th><th>Kondisi</th><th>Keterangan</th></tr></thead>
        <tbody>
        @foreach ($peminjaman->detail as $d)
            <tr>
                <td>{{ $d->alat->kode_alat }}</td><td>{{ $d->alat->nama_alat }}</td><td>{{ $d->jumlah }}</td>
                <td>@include('partials.kondisi-diminta', ['d' => $d])</td>
                <td>{{ $d->keterangan ?: '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
