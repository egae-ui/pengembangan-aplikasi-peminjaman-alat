@foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $k => $label)
    @if ($alat->{'stok_' . $k} > 0)
        <div style="margin:2px 0"><span class="badge badge-{{ $k }}">{{ $label }}: {{ $alat->{'stok_' . $k} }}</span></div>
    @endif
@endforeach
@if ($alat->stok_tersedia < 1)<span class="hint">-</span>@endif
