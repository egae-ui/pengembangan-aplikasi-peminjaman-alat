{{-- Daftar alat dinamis untuk form peminjaman. Variabel: $alatList --}}
@php $rows = old('items', [['id_alat' => request('alat'), 'jumlah' => 1]]); @endphp

<div id="items">
    @foreach ($rows as $i => $row)
        @include('partials.item-row', ['i' => $i, 'alatList' => $alatList, 'idAlat' => $row['id_alat'] ?? '', 'jumlah' => $row['jumlah'] ?? 1])
    @endforeach
</div>

<button type="button" class="btn btn-outline btn-sm" id="add-item">+ Tambah alat</button>

<template id="item-template">
    @include('partials.item-row', ['i' => '__INDEX__', 'alatList' => $alatList, 'idAlat' => '', 'jumlah' => 1])
</template>

@push('scripts')
    <script src="{{ asset('js/peminjaman-form.js') }}"></script>
@endpush
