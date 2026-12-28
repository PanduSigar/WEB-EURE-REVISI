@extends('layouts.customer')

@section('title', 'Create Account | EURE')

@section('content')
<section class="auth-shell">
    <div class="simple-dialog" style="max-width: 440px; text-align: center;">
        <div style="display: flex; justify-content: center; color: var(--wine); margin-bottom: 20px;">
            <a href="/" style="display: inline-flex; color: var(--wine);" aria-label="Beranda EURE">
                @include('customer.partials.eure-logo')
            </a>
        </div>

        <div class="auth-tabs" role="tablist" aria-label="Autentikasi pelanggan">
            <a href="{{ route('customer.login') }}" class="auth-tab" role="tab" aria-selected="false">Sign In</a>
            <a href="{{ route('customer.register') }}" class="auth-tab active" role="tab" aria-selected="true" aria-current="page">Create Account</a>
        </div>

        @if ($errors->any())
            <div class="auth-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.register.store') }}">
            @csrf

            <div class="field-group" style="text-align: left;">
                <label for="regName">Nama Lengkap</label>
                <input
                    id="regName"
                    name="nama"
                    type="text"
                    value="{{ old('nama') }}"
                    autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    required
                >
            </div>

            <div class="field-group" style="text-align: left;">
                <label for="regEmail">Email</label>
                <input
                    id="regEmail"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    required
                >
            </div>

            <div class="field-group" style="text-align: left;">
                <label for="regPhone">Nomor WhatsApp</label>
                <input
                    id="regPhone"
                    name="no_hp"
                    type="tel"
                    inputmode="tel"
                    value="{{ old('no_hp') }}"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    required
                >
            </div>

            <div class="field-group" style="text-align: left;">
                <label for="regPassword">Password</label>
                <div class="pw-wrap">
                    <input
                        id="regPassword"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        placeholder="Min. 8 karakter"
                        required
                    >
                    <button type="button" class="pw-toggle" onclick="toggleModalPw('regPassword', this)" aria-label="Tampilkan password">Lihat</button>
                </div>
            </div>

            <div class="field-group" style="text-align: left;">
                <label for="regPasswordConfirm">Konfirmasi Password</label>
                <input
                    id="regPasswordConfirm"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="btn-wine" style="margin-top: 6px;">Create Account</button>
        </form>

        <p class="auth-switch">
            Sudah punya akun? <a href="{{ route('customer.login') }}">Masuk di sini</a>
        </p>
    </div>
</section>
@endsection
