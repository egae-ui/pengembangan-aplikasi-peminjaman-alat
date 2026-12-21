<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Peminjaman Alat</title>
    <link rel="icon" type="image/svg+xml" href="{{ route('favicon') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
@php
    $user = auth()->user();

    // Format: role => ['Label Grup' => [[teks, route, pattern], ...]]
    // Key '' berarti grup tanpa label.
    $menus = [
        'admin' => [
            'Menu Utama' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ],
            'Master Data' => [
                ['Pengguna', 'admin.users.index',    'admin.users.*'],
                ['Kategori', 'admin.kategori.index', 'admin.kategori.*'],
                ['Alat',     'admin.alat.index',     'admin.alat.*'],
            ],
            'Transaksi' => [
                ['Peminjaman',   'admin.peminjaman.index',   'admin.peminjaman.*'],
                ['Pengembalian', 'admin.pengembalian.index', 'admin.pengembalian.*'],
            ],
            'Sistem' => [
                ['Log Aktivitas', 'admin.log.index', 'admin.log.*'],
            ],
        ],
        'petugas' => [
            'Menu Utama' => [
                ['Dashboard', 'petugas.dashboard', 'petugas.dashboard'],
            ],
            'Transaksi' => [
                ['Persetujuan',     'petugas.persetujuan.index',  'petugas.persetujuan.*'],
                ['Penyerahan Alat', 'petugas.serah.index',        'petugas.serah.*'],
                ['Pengembalian',    'petugas.pengembalian.index', 'petugas.pengembalian.*'],
            ],
            'Rekap' => [
                ['Laporan', 'petugas.laporan.index', 'petugas.laporan.*'],
            ],
        ],
        'peminjam' => [
            'Menu Utama' => [
                ['Dashboard', 'peminjam.dashboard', 'peminjam.dashboard'],
            ],
            'Peminjaman' => [
                ['Daftar Alat',       'peminjam.alat.index',        'peminjam.alat.*'],
                ['Peminjaman Saya',   'peminjam.peminjaman.index',  'peminjam.peminjaman.index'],
                ['Ajukan Peminjaman', 'peminjam.peminjaman.create', 'peminjam.peminjaman.create'],
            ],
        ],
    ];
@endphp

<div class="app">
    <aside class="sidebar" id="sidebar" aria-label="Menu utama">
        <div class="brand">
            <x-fluentui-box-toolbox-20 class="logo-icon" aria-hidden="true" />
            <span>Peminjaman Alat</span>
        </div>
       <nav>
    @foreach ($menus[$user->role] ?? [] as $group => $items)
        @if ($group !== '')
            <div class="nav-group-label">{{ $group }}</div>
        @endif

        @foreach ($items as [$label, $route, $pattern])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    @endforeach
</nav>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main">
        <header class="topbar">
            <button type="button" class="menu-btn" id="menuBtn" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            <div class="topbar-user">
                <span class="who">{{ $user->nama }} <small>{{ ucfirst($user->role) }}</small></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Logout</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/cari-select.js') }}"></script>
@stack('scripts')
</body>
</html>
