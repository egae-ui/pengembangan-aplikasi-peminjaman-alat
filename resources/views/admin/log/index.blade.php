@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<div class="toolbar">
    <form method="GET" class="filter">
        <select name="id_user">
            <option value="">Semua pengguna</option>
            @foreach ($userList as $u)
                <option value="{{ $u->id_user }}" @selected((string) request('id_user') === (string) $u->id_user)>{{ $u->nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Filter</button>
    </form>
</div>

<div class="card table-wrap">
    <table class="data-table" data-kosong="Belum ada aktivitas." data-export>
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Role</th><th>Aktivitas</th><th>IP</th></tr></thead>
        <tbody>
        @foreach ($log as $l)
            <tr>
                <td>{{ $l->waktu->format('d/m/Y H:i:s') }}</td>
                <td>{{ $l->user->nama }}</td>
                <td>{{ ucfirst($l->user->role) }}</td>
                <td>{{ $l->aktivitas }}</td>
                <td>{{ $l->ip_address ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@include('partials.datatable', ['export' => true])
@endsection
