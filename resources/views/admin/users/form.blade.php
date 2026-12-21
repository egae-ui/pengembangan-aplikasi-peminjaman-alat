@extends('layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Tambah User')
@section('content')
<div class="card">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
            </div>
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
                @if ($user->exists)<div class="hint">Kosongkan jika tidak ingin mengubah password.</div>@endif
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
            </div>
            <div>
                <label for="no_hp">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
            </div>
            <div>
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    @foreach (['admin', 'petugas', 'peminjam'] as $r)
                        <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @foreach (['aktif', 'nonaktif'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $user->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="full">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
