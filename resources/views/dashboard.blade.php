<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard · Peminjaman Alat</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <nav>
        <div class="nav-left">
            <h1>Peminjaman Alat</h1>
        </div>
        <div class="nav-right">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="box-left">
        <h1>Halo, {{ auth()->user()->nama }}</h1>
        <p>Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong></p>
    </div>
</body>
</html>
