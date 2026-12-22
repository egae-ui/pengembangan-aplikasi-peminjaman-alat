{{-- Kondisi unit yang dipinjam. Variabel: $d (detail_peminjaman) --}}
@php
    $rinci = ['baik' => (int) $d->ambil_baik, 'rusak_ringan' => (int) $d->ambil_rusak_ringan, 'rusak_berat' => (int) $d->ambil_rusak_berat];
    $labels = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'];
@endphp
@if (array_sum($rinci) === (int) $d->jumlah)
    @foreach ($rinci as $k => $n)
        @if ($n > 0)
            <div style="margin:2px 0"><span class="badge badge-{{ $k }}">{{ $labels[$k] }}: {{ $n }}</span></div>
        @endif
    @endforeach
@else
    <span class="hint">-</span>
@endif
