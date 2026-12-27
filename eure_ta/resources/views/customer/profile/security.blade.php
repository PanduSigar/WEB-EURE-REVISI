@extends('layouts.customer')

@section('title', 'Keamanan & Sandi | EURE')

@section('content')
<section aria-labelledby="securityPageTitle">
    <div class="collection-header" style="padding-bottom: 10px;">
        <h1 class="section-title" id="securityPageTitle">profile</h1>
    </div>

    <div class="profile-layout">
        @include('customer.partials.profile-sidebar', [
            'customer' => $customer,
            'activeTab' => 'security',
            'orderCount' => $orderCount,
        ])

        <div class="profile-panel">
            <h2 class="profile-panel-title">Keamanan &amp; Sandi</h2>
            <p class="profile-panel-sub">Perbarui kata sandi secara berkala untuk menjaga keamanan akun EURE Anda.</p>

            @if ($errors->any())
                <div class="auth-notice" role="alert" style="max-width: 720px; margin-bottom: 18px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="profile-form-card">
                <form action="{{ route('customer.profile.password') }}" method="POST" id="custSecurityForm">
                    @csrf
                    @method('PUT')

                    <div class="form-section-label">Kata Sandi Akun</div>

                    <div class="field-group">
                        <label for="cust_current_password">Kata Sandi Saat Ini</label>
                        <div class="pw-wrap">
                            <input
                                id="cust_current_password"
                                name="current_password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi saat ini"
                            >
                            <button type="button" class="pw-toggle js-toggle-pw" data-target="cust_current_password" aria-label="Tampilkan kata sandi saat ini" aria-pressed="false">Show</button>
                        </div>
                    </div>

                    <div class="field-group" style="margin-bottom: 8px;">
                        <label for="cust_new_password">Kata Sandi Baru (Minimal 8 Karakter)</label>
                        <div class="pw-wrap">
                            <input
                                id="cust_new_password"
                                name="new_password"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                            >
                            <button type="button" class="pw-toggle js-toggle-pw" data-target="cust_new_password" aria-label="Tampilkan kata sandi baru" aria-pressed="false">Show</button>
                        </div>
                    </div>

                    <div class="form-card-footer">
                        <span class="form-helper-text">Gunakan kombinasi huruf dan angka yang kuat.</span>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <button type="reset" class="btn-order-outline" style="padding: 12px 18px;">Batal</button>
                            <button type="submit" class="btn-wine" style="width: auto; padding: 13px 28px;">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.js-toggle-pw').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });
</script>
@endsection
