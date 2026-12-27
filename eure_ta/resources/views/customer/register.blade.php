@extends('layouts.customer')

@section('title', 'Daftar Akun | EURE')

@section('content')
@php
    $oldPhoneDigits = preg_replace('/^\+?62/', '', (string) old('no_hp', ''));
@endphp

<section class="auth-shell">
    <div class="simple-dialog">
        <div style="text-align: center; margin-bottom: 22px;">
            <a href="/" style="display: inline-flex; color: var(--wine);" aria-label="Beranda EURE">
                @include('customer.partials.eure-logo')
            </a>
        </div>

        <div class="auth-tabs" role="tablist" aria-label="Autentikasi pelanggan">
            <a href="{{ route('customer.login') }}" class="auth-tab">Sign In</a>
            <a href="{{ route('customer.register') }}" class="auth-tab active" aria-current="page">Create Account</a>
        </div>

        <h1 class="dialog-title">Registrasi</h1>
        <p class="dialog-sub">Buat akun EURE untuk pengalaman berbelanja yang lebih nyaman.</p>

        @if ($errors->any())
            <div class="auth-notice" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.register.store') }}" id="eure-register-form">
            @csrf

            <div class="field-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    value="{{ old('nama') }}"
                    autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    required
                >
            </div>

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
                <label for="no_hp_local">Nomor WhatsApp / Telepon</label>
                <div class="phone-group">
                    <span class="phone-prefix" aria-hidden="true">+62</span>
                    <input
                        id="no_hp_local"
                        type="tel"
                        inputmode="tel"
                        value="{{ $oldPhoneDigits }}"
                        autocomplete="tel-national"
                        placeholder="81234567890"
                        required
                    >
                    <input id="no_hp" name="no_hp" type="hidden" value="{{ old('no_hp') }}">
                </div>
            </div>

            <div class="field-group">
                <label for="password">Kata Sandi (Minimal 8 Karakter)</label>
                <div class="pw-wrap">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Tampilkan kata sandi" aria-pressed="false">Show</button>
                </div>
            </div>

            <div class="field-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="pw-wrap">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        placeholder="Ulangi kata sandi"
                        required
                    >
                    <button type="button" class="pw-toggle" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">Show</button>
                </div>
            </div>

            <button type="submit" class="btn-wine">Daftar Akun</button>
        </form>

        <p class="auth-switch">
            Sudah punya akun? <a href="{{ route('customer.login') }}">Masuk di sini</a>
        </p>
    </div>
</section>

<script>
    (() => {
        const localPhone = document.getElementById('no_hp_local');
        const hiddenPhone = document.getElementById('no_hp');
        const form = document.getElementById('eure-register-form');

        const normalizePhone = () => {
            if (!localPhone || !hiddenPhone) return;
            let digits = localPhone.value.replace(/\D/g, '');
            if (digits.startsWith('62')) {
                digits = digits.slice(2);
            } else if (digits.startsWith('0')) {
                digits = digits.slice(1);
            }
            hiddenPhone.value = digits ? `+62${digits}` : '';
        };

        localPhone?.addEventListener('input', normalizePhone);
        form?.addEventListener('submit', normalizePhone);
        normalizePhone();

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
    })();
</script>
@endsection
