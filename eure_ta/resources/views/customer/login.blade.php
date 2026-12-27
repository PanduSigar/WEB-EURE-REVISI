@extends('layouts.customer')

@section('title', 'Masuk | EURE')

@section('content')
<section class="auth-shell">
    <div class="simple-dialog">
        <div style="text-align: center; margin-bottom: 22px;">
            <a href="/" style="display: inline-flex; color: var(--wine);" aria-label="Beranda EURE">
                @include('customer.partials.eure-logo')
            </a>
        </div>

        <div class="auth-tabs" role="tablist" aria-label="Autentikasi pelanggan">
            <a href="{{ route('customer.login') }}" class="auth-tab active" aria-current="page">Sign In</a>
            <a href="{{ route('customer.register') }}" class="auth-tab">Create Account</a>
        </div>

        <h1 class="dialog-title">Selamat Datang</h1>
        <p class="dialog-sub">Masuk untuk menyimpan wishlist, keranjang belanja, dan memantau riwayat pesanan Anda.</p>

        @if ($errors->any())
            <div class="auth-notice" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.login.store') }}">
            @csrf

            <div class="field-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    required
                >
            </div>

            <div class="field-group">
                <label for="login_password">Kata Sandi</label>
                <div class="pw-wrap">
                    <input
                        id="login_password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button type="button" class="pw-toggle" data-toggle-password="login_password" aria-label="Tampilkan kata sandi" aria-pressed="false">Show</button>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; font-size: 12px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: var(--ink);">
                    <input id="remember" type="checkbox" name="remember" value="1" class="eure-checkbox">
                    <span>Ingat Saya</span>
                </label>
                <a href="{{ route('customer.password.forgot') }}" style="color: var(--wine); text-decoration: underline; text-underline-offset: 3px;">Lupa Kata Sandi?</a>
            </div>

            <button type="submit" class="btn-wine">Masuk</button>
        </form>

        <p class="auth-switch">
            Belum memiliki akun? <a href="{{ route('customer.register') }}">Daftar Sekarang</a>
        </p>
    </div>
</section>

<script>
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });
</script>
@endsection
