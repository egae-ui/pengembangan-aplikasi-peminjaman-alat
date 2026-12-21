@extends('layouts.app')
@section('title', $alat->exists ? 'Edit Alat' : 'Tambah Alat')
@section('content')
<div class="card">
    <form method="POST" action="{{ $alat->exists ? route('admin.alat.update', $alat) : route('admin.alat.store') }}">
        @csrf
        @if ($alat->exists) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="kode_alat">Kode alat</label>
                <input type="text" id="kode_alat" name="kode_alat" value="{{ old('kode_alat', $alat->kode_alat) }}" required>
            </div>
            <div>
                <label for="nama_alat">Nama alat</label>
                <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" required>
            </div>
            <div>
                <label for="id_kategori">Kategori</label>
                <select id="id_kategori" name="id_kategori" required>
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected((string) old('id_kategori', $alat->id_kategori) === (string) $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="merk">Merk</label>
                <input type="text" id="merk" name="merk" value="{{ old('merk', $alat->merk) }}">
            </div>
            <div class="full" style="border:1px solid var(--line); background:var(--g50); border-radius:8px; padding:16px">
                <strong>Rincian Stok Tersedia Berdasarkan Kondisi</strong>
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:14px; margin-top:12px">
                    @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $k => $label)
                        <div>
                            <label for="stok_{{ $k }}">{{ $label }}</label>
                            <input type="number" id="stok_{{ $k }}" name="stok_{{ $k }}" class="stok-kondisi" min="0"
                                   value="{{ old('stok_' . $k, $alat->{'stok_' . $k} ?? 0) }}" required>
                        </div>
                    @endforeach
                    <div>
                        <label for="jumlah_total">Jumlah Total (Otomatis)</label>
                        <input type="number" id="jumlah_total" data-dipinjam="{{ $dipinjam }}" value="{{ $alat->jumlah_total ?? 0 }}" readonly>
                    </div>
                </div>
                <div class="hint">Total = Baik + Rusak Ringan + Rusak Berat{{ $dipinjam ? " + {$dipinjam} unit sedang dipinjam" : '' }}. Semua kondisi dapat dipinjam.</div>
            </div>
            <div>
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $alat->lokasi) }}">
            </div>
            <div class="full">
                <label for="spesifikasi">Spesifikasi</label>
                <textarea id="spesifikasi" name="spesifikasi">{{ old('spesifikasi', $alat->spesifikasi) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.alat.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const total = document.getElementById('jumlah_total');
    const kolom = document.querySelectorAll('.stok-kondisi');
    const hitung = () => total.value = Array.from(kolom).reduce((n, k) => n + (Number(k.value) || 0), Number(total.dataset.dipinjam));
    kolom.forEach(k => k.addEventListener('input', hitung));
    hitung();
})();
</script>
@endpush
