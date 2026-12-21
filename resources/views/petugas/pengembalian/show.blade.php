@extends('layouts.app')
@section('title', 'Pemeriksaan Pengembalian')
@section('content')

@if ($pengembalian->status === 'selesai')
    @include('partials.detail-pengembalian', ['pengembalian' => $pengembalian])
    <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline">&laquo; Kembali</a>
@else
    <div class="card">
        <h2>{{ $pengembalian->peminjaman->kode_peminjaman }} @include('partials.status', ['status' => $pengembalian->status])</h2>
        <dl class="detail">
            <dt>Peminjam</dt><dd>{{ $pengembalian->peminjaman->user->nama }}</dd>
            <dt>Rencana kembali</dt><dd>{{ $pengembalian->peminjaman->tanggal_rencana_kembali->format('d/m/Y') }}</dd>
            <dt>Tanggal kembali</dt><dd>{{ $pengembalian->tanggal_kembali->format('d/m/Y') }}</dd>
            <dt>Denda</dt>
            <dd>
                @if ($pengembalian->hariTerlambat() > 0)
                    <span class="denda">Terlambat {{ $pengembalian->hariTerlambat() }} hari &middot; Rp {{ number_format($pengembalian->denda(), 0, ',', '.') }}</span>
                    <div class="hint">Tarif Rp {{ number_format(\App\Models\Pengembalian::TARIF_DENDA, 0, ',', '.') }} per hari.</div>
                @else
                    Tepat waktu, tidak ada denda
                @endif
            </dd>
        </dl>
    </div>

    <form method="POST" action="{{ route('petugas.pengembalian.selesai', $pengembalian) }}">
        @csrf
        <div class="card table-wrap">
            <table>
                <thead><tr><th>Alat</th><th>Dipinjam</th><th>Baik</th><th>Rusak ringan</th><th>Rusak berat</th><th>Hilang</th><th>Keterangan</th></tr></thead>
                <tbody>
                @foreach ($pengembalian->peminjaman->detail as $d)
                    @php
                        $lama = $detailLama->get($d->id_alat);
                        // Angka awal: isian sebelumnya, atau kondisi unit saat diserahkan
                        $awal = ['baik' => $d->ambil_baik, 'rusak_ringan' => $d->ambil_rusak_ringan,
                                 'rusak_berat' => $d->ambil_rusak_berat, 'hilang' => 0];
                        if ($lama) {
                            foreach ($awal as $k => $n) $awal[$k] = $lama->where('kondisi_alat', $k)->sum('jumlah_dikembalikan');
                        } elseif (array_sum($awal) < 1) {
                            $awal['baik'] = $d->jumlah;
                        }
                    @endphp
                    <tr>
                        <td>{{ $d->alat->nama_alat }}</td>
                        <td>{{ $d->jumlah }}</td>
                        @foreach ($awal as $k => $n)
                            <td style="width:100px">
                                <input type="number" name="items[{{ $d->id_alat }}][{{ $k }}]" min="0" max="{{ $d->jumlah }}"
                                       value="{{ old("items.{$d->id_alat}.{$k}", $n) }}" required>
                            </td>
                        @endforeach
                        <td>
                            <input type="text" name="items[{{ $d->id_alat }}][keterangan]" maxlength="500"
                                   value="{{ old("items.{$d->id_alat}.keterangan", $lama?->first()?->keterangan) }}">
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <label for="catatan">Catatan pengembalian</label>
            <textarea id="catatan" name="catatan">{{ old('catatan', $pengembalian->catatan) }}</textarea>
            <div class="hint">Total per alat harus sama dengan jumlah dipinjam. Unit kembali masuk stok sesuai kondisinya; unit hilang mengurangi jumlah total.</div>
        </div>

        <div class="form-actions" style="margin-top:0">
            <button class="btn" onclick="return confirm('Selesaikan pengembalian ini? Stok akan diperbarui.')">Selesaikan Pengembalian</button>
            <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endif
@endsection
