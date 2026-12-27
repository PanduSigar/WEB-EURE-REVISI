@extends('layouts.customer')

@section('title', 'Profil Saya | EURE')

@section('content')
<section aria-labelledby="profilePageTitle">
    <div class="collection-header" style="padding-bottom: 10px;">
        <h1 class="section-title" id="profilePageTitle">profile</h1>
    </div>

    <div class="profile-layout">
        @include('customer.partials.profile-sidebar', [
            'customer' => $customer,
            'activeTab' => 'profile',
            'orderCount' => $orderCount,
        ])

        <div class="profile-panel">
            <h2 class="profile-panel-title">Akun &amp; Alamat</h2>
            <p class="profile-panel-sub">Lengkapi data akun dan alamat pengiriman agar otomatis terisi saat checkout.</p>

            @if ($errors->any())
                <div class="auth-notice" role="alert" style="max-width: 720px; margin-bottom: 18px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="profile-form-card">
                <form action="/profil" method="POST" id="profileForm">
                    @csrf
                    @method('PUT')

                    <div class="form-section-label">Data Pribadi</div>
                    <div class="profile-form-grid">
                        <div class="field-group">
                            <label for="profName">Nama Lengkap</label>
                            <input
                                id="profName"
                                type="text"
                                name="nama"
                                value="{{ old('nama', $customer->nama) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>

                        <div class="field-group">
                            <label for="profPhone">Nomor WhatsApp / HP</label>
                            <input
                                id="profPhone"
                                type="tel"
                                name="no_hp"
                                value="{{ old('no_hp', $customer->no_hp ?? '') }}"
                                placeholder="08xxxxxxxxxx"
                            >
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="profEmail">Email</label>
                        <input
                            id="profEmail"
                            type="email"
                            name="email"
                            value="{{ old('email', $customer->email) }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-section-divider">
                        <div class="form-section-label">Alamat Pengiriman Utama</div>
                        <div class="field-group" style="margin-bottom: 4px;">
                            <label for="profAddress">Alamat Lengkap</label>
                            <textarea
                                id="profAddress"
                                name="alamat"
                                rows="3"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, dan kode pos"
                            >{{ old('alamat', $customer->alamat ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="form-card-footer">
                        <span class="form-helper-text">Tersimpan langsung pada akun EURE Anda.</span>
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
@endsection
