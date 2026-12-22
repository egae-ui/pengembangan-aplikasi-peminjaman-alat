@extends('layouts.app')
@section('title', 'Verifikasi Pengembalian')
@section('content')

@if ($pengembalian->status === 'selesai')
    @include('partials.detail-pengembalian', ['pengembalian' => $pengembalian])
    <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline">&laquo; Kembali</a>
@else
    @php
        $rencana = $pengembalian->peminjaman->tanggal_rencana_kembali;
        $tarif = \App\Models\Pengembalian::TARIF_DENDA;
        $tglKembali = old('tanggal_kembali', $pengembalian->tanggal_kembali->format('Y-m-d'));
        $hari = \Carbon\Carbon::parse($tglKembali)->greaterThan($rencana) ? (int) $rencana->diffInDays(\Carbon\Carbon::parse($tglKembali)) : 0;
        $kondisiOpsi = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat', 'hilang' => 'Hilang'];
    @endphp

    <div class="card">
        <h2>{{ $pengembalian->peminjaman->kode_peminjaman }} @include('partials.status', ['status' => $pengembalian->status])</h2>
        <dl class="detail">
            <dt>Peminjam</dt><dd>{{ $pengembalian->peminjaman->user->nama }}</dd>
            <dt>Tanggal pinjam</dt><dd>{{ $pengembalian->peminjaman->tanggal_pinjam->format('d/m/Y') }}</dd>
            <dt>Rencana kembali</dt><dd>{{ $rencana->format('d/m/Y') }}</dd>
            <dt>Denda</dt>
            <dd>
                @if ($hari > 0)
                    <span id="denda-teks" class="denda" data-rencana="{{ $rencana->format('Y-m-d') }}" data-tarif="{{ $tarif }}">Terlambat {{ $hari }} hari &middot; Rp {{ number_format($hari * $tarif, 0, ',', '.') }}</span>
                @else
                    <span id="denda-teks" data-rencana="{{ $rencana->format('Y-m-d') }}" data-tarif="{{ $tarif }}">Tepat waktu, tidak ada denda</span>
                @endif
                <div class="hint">Tarif Rp {{ number_format($tarif, 0, ',', '.') }} per hari keterlambatan. Denda ikut berubah saat tanggal kembali diubah.</div>
            </dd>
        </dl>
    </div>

    <form method="POST" action="{{ route('petugas.pengembalian.selesai', $pengembalian) }}">
        @csrf
        <div class="card form-card">
            <div class="card-head">Formulir Pemeriksaan Fisik &amp; Penyelesaian</div>
            <div class="card-body">
                <div class="form-grid">
                    <div>
                        <label for="tanggal_kembali">Tanggal Kembali <span class="wajib">*</span></label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ $tglKembali }}"
                               min="{{ $pengembalian->peminjaman->tanggal_pinjam->format('Y-m-d') }}" required>
                    </div>
                    <div class="full">
                        <label for="catatan">Catatan Verifikasi</label>
                        <textarea id="catatan" name="catatan">{{ old('catatan', $pengembalian->catatan) }}</textarea>
                    </div>
                </div>

                <div class="tabel-pemeriksaan">
                    <table id="tabel-pemeriksaan">
                        <thead>
                            <tr><th>Alat</th><th>Kondisi awal</th><th>Jumlah</th><th>Kondisi fisik</th><th>Keterangan</th><th></th></tr>
                        </thead>
                        <tbody>
                        @php $sudah = []; @endphp
                        @foreach ($baris as $n => $r)
                            @php $d = $r['d']; $pertama = ! isset($sudah[$d->id_alat]); $sudah[$d->id_alat] = true; @endphp
                            <tr data-alat="{{ $d->id_alat }}" data-dipinjam="{{ $d->jumlah }}" @unless ($pertama) class="lanjutan" @endunless>
                                <td>
                                    <input type="hidden" name="items[{{ $n }}][id_alat]" value="{{ $d->id_alat }}">
                                    @if ($pertama)
                                        <div class="alat-nama">{{ $d->alat->nama_alat }}</div>
                                        <div class="alat-kode">{{ $d->alat->kode_alat }}</div>
                                        <div class="hint">Dipinjam {{ $d->jumlah }} unit &middot; <span data-terisi></span></div>
                                    @else
                                        <span class="hint">&crarr; {{ $d->alat->nama_alat }} (kondisi lain)</span>
                                    @endif
                                </td>
                                <td>@if ($pertama) @include('partials.kondisi-diminta', ['d' => $d]) @endif</td>
                                <td style="width:110px">
                                    <input type="number" name="items[{{ $n }}][jumlah]" min="0" max="{{ $d->jumlah }}" value="{{ $r['jumlah'] }}" required aria-label="Jumlah">
                                </td>
                                <td style="width:180px">
                                    <select name="items[{{ $n }}][kondisi]" required aria-label="Kondisi fisik">
                                        @foreach ($kondisiOpsi as $v => $l)
                                            <option value="{{ $v }}" @selected($r['kondisi'] === $v)>{{ $l }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="items[{{ $n }}][keterangan]" maxlength="500" value="{{ $r['keterangan'] }}" placeholder="Catatan kondisi..." aria-label="Keterangan">
                                </td>
                                <td class="aksi">
                                    @if ($pertama)
                                        <button type="button" class="btn btn-outline btn-sm" data-pisah title="Tambah baris untuk kondisi lain pada alat ini">+ Pisah</button>
                                    @else
                                        <button type="button" class="btn btn-danger btn-sm" data-hapus>Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <template id="baris-templat">
                    <tr class="lanjutan">
                        <td>
                            <input type="hidden" name="items[__INDEX__][id_alat]" value="">
                            <span class="hint">&crarr; <span class="nama-lanjutan"></span> (kondisi lain)</span>
                        </td>
                        <td></td>
                        <td style="width:110px"><input type="number" name="items[__INDEX__][jumlah]" min="0" value="1" required aria-label="Jumlah"></td>
                        <td style="width:180px">
                            <select name="items[__INDEX__][kondisi]" required aria-label="Kondisi fisik">
                                @foreach ($kondisiOpsi as $v => $l)
                                    <option value="{{ $v }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="items[__INDEX__][keterangan]" maxlength="500" placeholder="Catatan kondisi..." aria-label="Keterangan"></td>
                        <td class="aksi"><button type="button" class="btn btn-danger btn-sm" data-hapus>Hapus</button></td>
                    </tr>
                </template>

                <div class="hint" style="margin-top:10px">
                    Total per alat harus sama dengan jumlah dipinjam. Kalau satu alat kembali dengan kondisi berbeda, klik &ldquo;+ Pisah&rdquo;.
                    Unit baik, rusak ringan, dan rusak berat kembali ke stok sesuai kondisinya; unit hilang mengurangi jumlah total.
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top:0">
            <button class="btn" onclick="return confirm('Selesaikan pengembalian ini? Stok akan diperbarui.')">Selesaikan Pengembalian</button>
            <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>

    @push('scripts')
        <script src="{{ asset('js/verifikasi-pengembalian.js') }}"></script>
    @endpush
@endif
@endsection
