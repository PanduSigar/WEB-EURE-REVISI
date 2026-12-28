@extends('layouts.customer')

@section('title', 'Sign In | EURE')

@section('content')
<section class="auth-shell">
    <div class="simple-dialog" style="max-width: 440px; text-align: center;">
        <div style="display: flex; justify-content: center; color: var(--wine); margin-bottom: 20px;">
            <a href="/" style="display: inline-flex; color: var(--wine);" aria-label="Beranda EURE">
                @include('customer.partials.eure-logo')
            </a>
        </div>

        <div class="auth-tabs" role="tablist" aria-label="Autentikasi pelanggan">
            <a href="{{ route('customer.login') }}" class="auth-tab active" role="tab" aria-selected="true" aria-current="page">Sign In</a>
            <a href="{{ route('customer.register') }}" class="auth-tab" role="tab" aria-selected="false">Create Account</a>
        </div>

        @if ($errors->any())
            <div class="auth-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.login.store') }}">
            @csrf

            <div class="field-group" style="text-align: left;">
                <label for="loginEmail">Email</label>
                <input
                    id="loginEmail"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    required
                >
            </div>

            <div class="field-group" style="text-align: left;">
                <label for="loginPassword">Password</label>
                <div class="pw-wrap">
                    <input
                        id="loginPassword"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button type="button" class="pw-toggle" onclick="toggleModalPw('loginPassword', this)" aria-label="Tampilkan kata sandi">Lihat</button>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: -6px 0 16px; font-size: 11.5px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: var(--muted);">
                    <input id="remember" type="checkbox" name="remember" value="1" class="eure-checkbox">
                    <span>Ingat Saya</span>
                </label>
                <a href="{{ route('customer.password.forgot') }}" style="color: var(--muted); text-decoration: underline; text-underline-offset: 3px;">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn-wine" style="margin-top: 6px;">Sign In</button>
        </form>

        <p class="auth-switch">
            Belum punya akun? <a href="{{ route('customer.register') }}">Daftar di sini</a>
        </p>
    </div>
</section>
@endsection
