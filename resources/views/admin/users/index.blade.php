@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="role">
            <option value="">Semua role</option>
            @foreach (['admin', 'petugas', 'peminjam'] as $r)
                <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Terapkan</button>
    </form>
    <a href="{{ route('admin.users.create') }}" class="btn">+ Tambah User</a>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Data tidak ditemukan.">
        <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>No. HP</th><th>Role</th><th>Status</th><th class="no-sort">Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td>{{ $u->nama }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->email ?? '-' }}</td>
                <td>{{ $u->no_hp ?? '-' }}</td>
                <td>{{ ucfirst($u->role) }}</td>
                <td>@include('partials.status', ['status' => $u->status])</td>
                <td class="aksi">
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => false])
@endsection
