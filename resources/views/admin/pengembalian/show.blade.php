@extends('layouts.app')
@section('title', 'Detail Pengembalian')
@section('content')
@include('partials.detail-pengembalian', ['pengembalian' => $pengembalian])
<a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline">&laquo; Kembali</a>
@endsection
