<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Owner | EURE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --eure-canvas: #F4F6FB;
            --eure-surface: #FFFFFF;
            --eure-ink: #1E293B;
            --eure-navy: #2F3E7A;
            --eure-blue: #2563EB;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            background: var(--eure-canvas);
            color: var(--eure-ink);
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            min-height: 100svh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(420px, 620px);
            background: var(--eure-canvas);
        }

        .login-editorial {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(40px, 7vw, 96px);
        }

        .login-brand {
            width: 132px;
            height: auto;
            display: block;
            margin-bottom: clamp(48px, 9vh, 96px);
        }

        .login-kicker {
            margin: 0 0 16px;
            color: var(--eure-blue);
            font-family: "Montserrat", sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.18em;
        }

        .login-editorial h1 {
            max-width: 620px;
            margin: 0;
            font-family: "Montserrat", sans-serif;
            font-size: clamp(42px, 5vw, 72px);
            line-height: 1.02;
            letter-spacing: -0.04em;
            color: var(--eure-ink);
        }

        .login-editorial h1 span {
            color: var(--eure-blue);
        }

        .login-editorial-copy {
            max-width: 520px;
            margin: 24px 0 0;
            color: rgba(30, 41, 59, 0.72);
            font-size: 17px;
            line-height: 1.7;
        }

        .login-card-side {
            display: flex;
            align-items: center;
            padding: clamp(24px, 4vw, 56px);
        }

        .login-card {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            border-radius: 20px;
            background: var(--eure-navy);
            box-shadow: 0 24px 48px rgba(30, 41, 59, 0.16);
            padding: clamp(32px, 5vw, 52px);
        }

        .login-card h2 {
            margin: 0 0 8px;
            color: var(--eure-surface);
            font-family: "Montserrat", sans-serif;
            font-size: 28px;
            letter-spacing: -0.02em;
        }

        .login-card-intro {
            margin: 0 0 32px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
        }

        .eure-alert {
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.10);
            color: var(--eure-surface);
            padding: 12px 14px;
            font-size: 13px;
        }

        .eure-alert__title {
            margin: 0 0 6px;
            font-weight: 700;
        }

        .eure-alert__list {
            margin: 0;
            padding-left: 18px;
        }

        .eure-form-group {
            margin-bottom: 20px;
        }

        .eure-form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--eure-surface);
            font-size: 13px;
            font-weight: 700;
        }

        .eure-input-wrap {
            position: relative;
        }

        .eure-form-input {
            width: 100%;
            height: 54px;
            border: 1px solid rgba(255, 255, 255, 0.58);
            border-radius: 10px;
            background: var(--eure-surface);
            color: var(--eure-ink);
            padding: 0 16px;
            outline: none;
            font: 600 15px "Plus Jakarta Sans", sans-serif;
        }

        .eure-form-input--password {
            padding-right: 82px;
        }

        .eure-form-input:focus {
            border-color: var(--eure-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.28);
        }

        .eure-password-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            min-width: 64px;
            height: 38px;
            border: 0;
            border-radius: 8px;
            background: var(--eure-canvas);
            color: var(--eure-navy);
            font: 700 13px "Plus Jakarta Sans", sans-serif;
            cursor: pointer;
        }

        .eure-error-msg {
            margin-top: 7px;
            color: var(--eure-surface);
            font-size: 12px;
            font-weight: 600;
        }

        .eure-login-btn {
            width: 100%;
            height: 54px;
            margin-top: 8px;
            border: 1px solid var(--eure-surface);
            border-radius: 10px;
            background: var(--eure-surface);
            color: var(--eure-navy);
            font-family: "Montserrat", sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.12em;
            cursor: pointer;
        }

        .eure-login-btn:hover:not(:disabled) {
            background: var(--eure-canvas);
        }

        .eure-login-btn:disabled {
            cursor: wait;
            opacity: 0.72;
        }

        @media (max-width: 900px) {
            .login-shell {
                grid-template-columns: 1fr;
                padding: 24px;
            }

            .login-editorial {
                padding: 24px 8px 40px;
            }

            .login-brand {
                width: 112px;
                margin-bottom: 40px;
            }

            .login-editorial h1 {
                font-size: clamp(38px, 12vw, 56px);
            }

            .login-card-side {
                padding: 0;
            }
        }

        @media (max-width: 520px) {
            .login-shell {
                padding: 16px;
            }

            .login-editorial {
                padding: 16px 4px 32px;
            }

            .login-editorial-copy {
                font-size: 15px;
            }

            .login-card {
                padding: 28px 20px;
            }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="login-editorial" aria-label="Pemilik EURE">
        <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="login-brand">
        <p class="login-kicker">OWNER ACCESS</p>
        <h1>Pantau performa <span>EURE</span>.</h1>
        <p class="login-editorial-copy">Masuk untuk memantau performa penjualan dan laporan EURE.</p>
    </section>

    <section class="login-card-side">
        <div class="login-card">
            <h2 id="login-heading">Masuk Pemilik</h2>
            <p class="login-card-intro">Gunakan akun pemilik terdaftar untuk melanjutkan.</p>

            @if ($errors->any())
                <div class="eure-alert" role="alert">
                    <p class="eure-alert__title">Login gagal. Periksa kembali data masuk Anda:</p>
                    <ul class="eure-alert__list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/pemilik/masuk') }}" id="eure-login-form" aria-labelledby="login-heading">
                @csrf

                <div class="eure-form-group">
                    <label for="email" class="eure-form-label">Email atau Username</label>
                    <input
                        id="email"
                        type="text"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="eure-form-input"
                        placeholder="pemilik@eure.id"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                    @error('email')
                        <div id="email-error" class="eure-error-msg" role="alert">Error: {{ $message }}</div>
                    @enderror
                </div>

                <div class="eure-form-group">
                    <label for="password" class="eure-form-label">Password</label>
                    <div class="eure-input-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="eure-form-input eure-form-input--password"
                            placeholder="••••••••"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        >
                        <button type="button" class="eure-password-toggle" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false">Lihat</button>
                    </div>
                    @error('password')
                        <div id="password-error" class="eure-error-msg" role="alert">Error: {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="eure-login-btn" id="eure-submit-btn">Masuk</button>
            </form>
        </div>
    </section>
</main>

<script>
    (function () {
        var toggle = document.getElementById('toggle-password');
        var passwordInput = document.getElementById('password');
        var form = document.getElementById('eure-login-form');
        var submitBtn = document.getElementById('eure-submit-btn');

        if (toggle && passwordInput) {
            toggle.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggle.textContent = isHidden ? 'Tutup' : 'Lihat';
                toggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        }

        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            });
        }
    })();
</script>
</body>
</html>
