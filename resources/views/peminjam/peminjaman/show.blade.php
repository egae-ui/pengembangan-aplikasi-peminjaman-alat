@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
@include('partials.detail-peminjaman', ['peminjaman' => $peminjaman])

@if ($peminjaman->pengembalian)
    @include('partials.detail-pengembalian', ['pengembalian' => $peminjaman->pengembalian])
@endif

@if ($peminjaman->status === 'dipinjam' && ! $peminjaman->pengembalian)
    @php
        $rencana = $peminjaman->tanggal_rencana_kembali;
        $tarif = \App\Models\Pengembalian::TARIF_DENDA;
        $tglKembali = old('tanggal_kembali', now()->toDateString());
        $hari = \Carbon\Carbon::parse($tglKembali)->greaterThan($rencana) ? (int) $rencana->diffInDays(\Carbon\Carbon::parse($tglKembali)) : 0;
    @endphp
    <div class="card">
        <h2>Pengembalian</h2>
        <form method="POST" action="{{ route('peminjam.peminjaman.kembali', $peminjaman) }}" onsubmit="return confirm('Ajukan pengembalian alat dengan tanggal ini?')">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="tanggal_kembali">Tanggal kembali <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ $tglKembali }}"
                           min="{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}" required>
                    <div class="hint">Rencana kembali {{ $rencana->format('d/m/Y') }}. Pilih tanggal setelah itu untuk melihat denda.</div>
                </div>
                <div>
                    <label>Denda</label>
                    @if ($hari > 0)
                        <div id="denda-teks" class="denda" data-rencana="{{ $rencana->format('Y-m-d') }}" data-tarif="{{ $tarif }}">Terlambat {{ $hari }} hari &middot; Rp {{ number_format($hari * $tarif, 0, ',', '.') }}</div>
                    @else
                        <div id="denda-teks" data-rencana="{{ $rencana->format('Y-m-d') }}" data-tarif="{{ $tarif }}">Tepat waktu, tidak ada denda</div>
                    @endif
                    <div class="hint">Tarif Rp {{ number_format($tarif, 0, ',', '.') }} per hari keterlambatan.</div>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn">Ajukan Pengembalian</button>
            </div>
        </form>
    </div>
    @push('scripts')
        <script src="{{ asset('js/denda-tanggal.js') }}"></script>
    @endpush
@endif

<div class="form-actions" style="margin-top:0">
    @if ($peminjaman->status === 'diajukan')
        <form method="POST" action="{{ route('peminjam.peminjaman.batal', $peminjaman) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
            @csrf
            <button class="btn btn-danger">Batalkan Pengajuan</button>
        </form>
    @endif

    <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline">&laquo; Kembali</a>
</div>
@endsection
