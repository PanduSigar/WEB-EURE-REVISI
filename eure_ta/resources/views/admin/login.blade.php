<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | EURE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="eure-site-body antialiased">
    <main class="eure-auth-page min-h-screen">
        <div class="mx-auto flex min-h-screen max-w-[460px] flex-col items-center justify-center px-5 py-12 sm:py-16">
            <a href="/" class="eure-auth-brand" aria-label="Beranda EURE">
                <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="h-auto w-[108px]">
            </a>

            <div class="eure-auth-card">
                <header class="eure-auth-card__head">
                    <h1 id="login-heading" class="eure-auth-card__title">Selamat Datang</h1>
                    <p class="eure-auth-card__subtitle">Masuk untuk mengelola katalog, stok, dan pesanan EURE</p>
                </header>

                <div class="eure-auth-divider" aria-hidden="true">
                    <span>Panel Admin</span>
                </div>

                @if ($errors->any())
                    <div class="eure-checkout__errors mt-4" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/admin/masuk') }}" id="eure-login-form" class="eure-auth-form" aria-labelledby="login-heading">
                    @csrf

                    <div class="eure-auth-field">
                        <label for="email">Email atau Username</label>
                        <input
                            id="email"
                            name="email"
                            type="text"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="eure-auth-input"
                            placeholder="admin@eure.id"
                            @error('email') aria-invalid="true" @enderror
                        >
                    </div>

                    <div class="eure-auth-field">
                        <label for="password">Kata Sandi</label>
                        <div class="eure-auth-password">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="eure-auth-input"
                                placeholder="Masukkan kata sandi"
                                @error('password') aria-invalid="true" @enderror
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                class="eure-auth-eye"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true">
                                    <path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z" stroke="currentColor" stroke-width="1.5"/>
                                    <circle cx="12" cy="12" r="2.8" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="eure-submit-btn" class="eure-auth-submit">
                        <span id="eure-submit-label">Masuk</span>
                        <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true">
                            <path d="M4 10h12m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <div class="eure-auth-card__foot">
                    <p><a href="/">Kembali ke Beranda</a> &middot; <a href="{{ url('/pemilik/masuk') }}">Login Pemilik</a></p>
                </div>
            </div>
        </div>
    </main>

    <script>
        (() => {
            const toggle = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const form = document.getElementById('eure-login-form');
            const submitBtn = document.getElementById('eure-submit-btn');
            const submitLabel = document.getElementById('eure-submit-label');

            toggle?.addEventListener('click', () => {
                if (!passwordInput) return;
                const show = passwordInput.type === 'password';
                passwordInput.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });

            form?.addEventListener('submit', () => {
                if (submitBtn) submitBtn.disabled = true;
                if (submitLabel) submitLabel.textContent = 'Memproses...';
            });
        })();
    </script>
</body>
</html>
