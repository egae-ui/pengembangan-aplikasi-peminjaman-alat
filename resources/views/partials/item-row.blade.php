{{-- Satu baris pemilihan alat. Variabel: $i (index), $alatList, $idAlat, $kondisi, $jumlah, $keterangan --}}
<div class="item-row">
    <select name="items[{{ $i }}][id_alat]" data-cari required>
        <option value="">-- Pilih alat --</option>
        @foreach ($alatList as $a)
            <option value="{{ $a->id_alat }}"
                    data-baik="{{ $a->stok_baik }}" data-rusak-ringan="{{ $a->stok_rusak_ringan }}" data-rusak-berat="{{ $a->stok_rusak_berat }}"
                    @selected((string) $idAlat === (string) $a->id_alat)>
                {{ $a->kode_alat }} - {{ $a->nama_alat }} (stok {{ $a->stok_tersedia }})
            </option>
        @endforeach
    </select>
    <select name="items[{{ $i }}][kondisi]" required aria-label="Kondisi">
        <option value="">-- Kondisi --</option>
        @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat'] as $v => $l)
            <option value="{{ $v }}" @selected((string) $kondisi === $v)>{{ $l }}</option>
        @endforeach
    </select>
    <input type="number" name="items[{{ $i }}][jumlah]" min="1" value="{{ $jumlah }}" required aria-label="Jumlah">
    <input type="text" name="items[{{ $i }}][keterangan]" maxlength="500" value="{{ $keterangan }}" placeholder="Keterangan (opsional)" aria-label="Keterangan">
    <button type="button" class="btn btn-danger btn-sm" data-remove>Hapus</button>
</div>
