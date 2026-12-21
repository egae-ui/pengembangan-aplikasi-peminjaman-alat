{{-- Satu baris pemilihan alat. Variabel: $i (index), $alatList, $idAlat, $jumlah --}}
<div class="item-row">
    <select name="items[{{ $i }}][id_alat]" data-cari required>
        <option value="">-- Pilih alat --</option>
        @foreach ($alatList as $a)
            <option value="{{ $a->id_alat }}" @selected((string) $idAlat === (string) $a->id_alat)>
                {{ $a->kode_alat }} - {{ $a->nama_alat }} (stok {{ $a->stok_tersedia }})
            </option>
        @endforeach
    </select>
    <input type="number" name="items[{{ $i }}][jumlah]" min="1" value="{{ $jumlah }}" required aria-label="Jumlah">
    <button type="button" class="btn btn-danger btn-sm" data-remove>Hapus</button>
</div>
