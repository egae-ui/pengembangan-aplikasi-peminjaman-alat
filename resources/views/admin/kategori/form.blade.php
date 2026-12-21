@extends('layouts.app')
@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="card">
    <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif

        <div class="form-grid">
            <div class="full">
                <label for="nama_kategori">Nama kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
            </div>
            <div class="full">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan">{{ old('keterangan', $kategori->keterangan) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
