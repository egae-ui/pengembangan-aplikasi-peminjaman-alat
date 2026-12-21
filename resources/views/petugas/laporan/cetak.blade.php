<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan {{ ucfirst($jenis) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ route('favicon') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cetak-page">
    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <h1>Laporan {{ $jenis === 'stok' ? 'Stok / Kondisi Alat' : ucfirst($jenis) }}</h1>
    <div class="meta">
        @if ($jenis !== 'stok')
            Periode {{ \Illuminate\Support\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Illuminate\Support\Carbon::parse($sampai)->format('d/m/Y') }} &middot;
        @endif
        Dicetak {{ now()->format('d/m/Y H:i') }} oleh {{ auth()->user()->nama }}
    </div>

    @include('petugas.laporan._tabel')
</body>
</html>
