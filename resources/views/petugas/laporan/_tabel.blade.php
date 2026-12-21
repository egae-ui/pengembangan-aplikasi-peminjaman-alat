@php $tgl = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d/m/Y') : '-'; @endphp

@if ($jenis === 'peminjaman')
    <table class="data-table" data-export data-kosong="Tidak ada data pada rentang tanggal ini.">
        <thead><tr><th>No</th><th>Kode</th><th>Peminjam</th><th>Diajukan</th><th>Tgl pinjam</th><th>Rencana kembali</th><th>Jml alat</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($rows as $r)
            <tr>
                <td>{{ $loop->iteration + (method_exists($rows, 'firstItem') ? $rows->firstItem() - 1 : 0) }}</td>
                <td>{{ $r->kode_peminjaman }}</td><td>{{ $r->peminjam }}</td>
                <td>{{ $tgl($r->tanggal_pengajuan) }}</td><td>{{ $tgl($r->tanggal_pinjam) }}</td><td>{{ $tgl($r->tanggal_rencana_kembali) }}</td>
                <td>{{ $r->total_alat }}</td><td>{{ ucfirst($r->status) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@elseif ($jenis === 'pengembalian')
    <table class="data-table" data-export data-kosong="Tidak ada data pada rentang tanggal ini.">
        <thead><tr><th>No</th><th>Kode peminjaman</th><th>Peminjam</th><th>Petugas</th><th>Rencana kembali</th><th>Tgl kembali</th><th>Denda</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($rows as $r)
            <tr>
                <td>{{ $loop->iteration + (method_exists($rows, 'firstItem') ? $rows->firstItem() - 1 : 0) }}</td>
                <td>{{ $r->kode_peminjaman }}</td><td>{{ $r->peminjam }}</td><td>{{ $r->petugas ?? '-' }}</td>
                <td>{{ $tgl($r->tanggal_rencana_kembali) }}</td><td>{{ $tgl($r->tanggal_kembali) }}</td>
                <td>{{ $r->denda > 0 ? 'Rp ' . number_format($r->denda, 0, ',', '.') : '-' }}</td>
                <td>{{ ucfirst($r->status) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <table class="data-table" data-export data-kosong="Belum ada data alat.">
        <thead><tr><th>No</th><th>Kode</th><th>Nama alat</th><th>Kategori</th><th>Total</th><th>Tersedia</th><th>Kondisi</th><th>Lokasi</th></tr></thead>
        <tbody>
        @foreach ($rows as $r)
            <tr>
                <td>{{ $loop->iteration + (method_exists($rows, 'firstItem') ? $rows->firstItem() - 1 : 0) }}</td>
                <td>{{ $r->kode_alat }}</td><td>{{ $r->nama_alat }}</td><td>{{ $r->nama_kategori }}</td>
                <td>{{ $r->jumlah_total }}</td><td>{{ $r->stok_tersedia }}</td>
                <td>Baik {{ $r->stok_baik }}, Rusak ringan {{ $r->stok_rusak_ringan }}, Rusak berat {{ $r->stok_rusak_berat }}</td><td>{{ $r->lokasi ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
