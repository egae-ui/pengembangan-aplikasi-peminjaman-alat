@php
    use Illuminate\Support\Str;

    // Kumpulan ikon (SVG, gaya garis)
    $icons = [
        'home'      => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'tag'       => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
        'box'       => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
        'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>',
        'return'    => '<polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/>',
        'activity'  => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'check'     => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'search'    => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'file'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        'plus'      => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>',
        'list'      => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
    ];

    // Menu per role. 'route' = nama route; kalau route belum dibuat, link otomatis '#'.
    $menus = [
        'admin' => [
            ['items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'admin.dashboard'],
            ]],
            ['title' => 'Data Master', 'items' => [
                ['label' => 'Kelola User',  'icon' => 'users', 'route' => 'admin.users.index'],
                ['label' => 'Kategori',     'icon' => 'tag',   'route' => 'admin.kategori.index'],
                ['label' => 'Alat',         'icon' => 'box',   'route' => 'admin.alat.index'],
            ]],
            ['title' => 'Transaksi', 'items' => [
                ['label' => 'Data Peminjaman', 'icon' => 'clipboard', 'route' => 'admin.peminjaman.index'],
                ['label' => 'Pengembalian',    'icon' => 'return',    'route' => 'admin.pengembalian.index'],
            ]],
            ['title' => 'Audit', 'items' => [
                ['label' => 'Log Aktivitas', 'icon' => 'activity', 'route' => 'admin.log.index'],
            ]],
        ],
        'petugas' => [
            ['items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'petugas.dashboard'],
            ]],
            ['title' => 'Transaksi', 'items' => [
                ['label' => 'Persetujuan Peminjaman',  'icon' => 'check',  'route' => 'petugas.persetujuan.index'],
                ['label' => 'Pemantauan Pengembalian', 'icon' => 'search', 'route' => 'petugas.pengembalian.index'],
            ]],
            ['title' => 'Laporan', 'items' => [
                ['label' => 'Cetak Laporan', 'icon' => 'file', 'route' => 'petugas.laporan.index'],
            ]],
        ],
        'peminjam' => [
            ['items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'peminjam.dashboard'],
            ]],
            ['title' => 'Peminjaman', 'items' => [
                ['label' => 'Daftar Alat',        'icon' => 'list',   'route' => 'peminjam.alat.index'],
                ['label' => 'Ajukan Peminjaman',  'icon' => 'plus',   'route' => 'peminjam.peminjaman.create'],
                ['label' => 'Pengembalian Alat',  'icon' => 'return', 'route' => 'peminjam.pengembalian.index'],
            ]],
        ],
    ];

    $groups = $menus[auth()->user()->role] ?? [];
@endphp

<aside class="sidebar" id="sidebar" aria-label="Menu utama">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
        </span>
        <span class="brand-text">Peminjaman Alat</span>
    </div>

    <nav class="sidebar-nav">
        @foreach ($groups as $group)
            <div class="nav-group">
                @isset($group['title'])
                    <p class="nav-title">{{ $group['title'] }}</p>
                @endisset

                <ul>
                    @foreach ($group['items'] as $item)
                        @php
                            $exists = Route::has($item['route']);
                            $match  = Str::endsWith($item['route'], '.dashboard')
                                        ? $item['route']
                                        : Str::beforeLast($item['route'], '.') . '.*';
                            $active = $exists && request()->routeIs($match);
                        @endphp
                        <li>
                            <a href="{{ $exists ? route($item['route']) : '#' }}"
                               class="nav-link {{ $active ? 'is-active' : '' }}"
                               @if ($active) aria-current="page" @endif>
                                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$item['icon']] !!}</svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
</aside>
