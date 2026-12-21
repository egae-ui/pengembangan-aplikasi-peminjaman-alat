<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Peminjaman Alat</title>
    <link rel="icon" type="image/svg+xml" href="{{ route('favicon') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-box">
        <x-fluentui-box-toolbox-20 class="login-logo" aria-hidden="true" />
        <h1>Peminjaman Alat</h1>
        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            @if ($errors->has('login'))
                <div class="alert">{{ $errors->first('login') }}</div>
            @endif

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
                   class="{{ $errors->has('username') ? 'is-invalid' : '' }}" autofocus required>
            @error('username')
                <p class="error-text">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                <button type="button" class="toggle-password" id="togglePassword"
                        aria-label="Tampilkan password" aria-pressed="false">
                    {{-- Mata terbuka: password tersembunyi, klik untuk menampilkan --}}
                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    {{-- Mata dicoret: password terlihat, klik untuk menyembunyikan --}}
                    <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                        <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                        <line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

    <script>
        (function () {
            var input = document.getElementById('password');
            var btn = document.getElementById('togglePassword');

            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('is-visible', show);
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
