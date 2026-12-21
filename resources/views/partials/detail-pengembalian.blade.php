<div class="card">
    <h2>{{ $pengembalian->peminjaman->kode_peminjaman }} @include('partials.status', ['status' => $pengembalian->status])</h2>
    <dl class="detail">
        <dt>Peminjam</dt><dd>{{ $pengembalian->peminjaman->user->nama }}</dd>
        <dt>Rencana kembali</dt><dd>{{ $pengembalian->peminjaman->tanggal_rencana_kembali->format('d/m/Y') }}</dd>
        <dt>Tanggal kembali</dt><dd>{{ $pengembalian->tanggal_kembali->format('d/m/Y') }}</dd>
        <dt>Keterlambatan</dt>
        <dd>
            @if ($pengembalian->hariTerlambat() > 0)
                <span class="denda">{{ $pengembalian->hariTerlambat() }} hari &middot; denda Rp {{ number_format($pengembalian->denda(), 0, ',', '.') }}</span>
                <div class="hint">Tarif Rp {{ number_format(\App\Models\Pengembalian::TARIF_DENDA, 0, ',', '.') }} per hari.</div>
            @else
                Tepat waktu
            @endif
        </dd>
        <dt>Petugas</dt><dd>{{ $pengembalian->petugas->nama ?? '-' }}</dd>
        <dt>Catatan</dt><dd>{{ $pengembalian->catatan ?: '-' }}</dd>
    </dl>
</div>

@if ($pengembalian->detail->isNotEmpty())
    <div class="card table-wrap">
        <table>
            <thead><tr><th>Alat</th><th>Jumlah dikembalikan</th><th>Kondisi</th><th>Keterangan</th></tr></thead>
            <tbody>
            @foreach ($pengembalian->detail as $d)
                <tr>
                    <td>{{ $d->alat->nama_alat }}</td>
                    <td>{{ $d->jumlah_dikembalikan }}</td>
                    <td>@include('partials.status', ['status' => $d->kondisi_alat])</td>
                    <td>{{ $d->keterangan ?: '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
