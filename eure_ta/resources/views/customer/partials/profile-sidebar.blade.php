@php
    $sidebarCustomer = $customer ?? Auth::guard('web')->user();
    $initialChar = strtoupper(mb_substr(trim((string) ($sidebarCustomer->nama ?? 'E')), 0, 1));
    $activeTab = $activeTab ?? 'profile';
    $sidebarOrderCount = $orderCount ?? null;
    $sidebarWishlistCount = $headerWishlistCount ?? count($wishlistedProductIds ?? []);
@endphp

<aside class="profile-sidebar" aria-label="Menu akun">
    <div class="profile-identity">
        <div class="profile-avatar" aria-hidden="true">{{ $initialChar ?: 'E' }}</div>
        <div style="min-width: 0;">
            <div class="profile-name">{{ $sidebarCustomer->nama ?? 'Pelanggan EURE' }}</div>
            <div class="profile-email">{{ $sidebarCustomer->email ?? ($sidebarCustomer->no_hp ?: '-') }}</div>
        </div>
    </div>

    <ul class="profile-menu">
        <li>
            <a href="/profil" class="{{ $activeTab === 'profile' ? 'active' : '' }}" @if($activeTab === 'profile') aria-current="page" @endif>
                <span>Profil &amp; Alamat</span>
            </a>
        </li>
        <li>
            <a href="/pesanan-saya" class="{{ $activeTab === 'orders' ? 'active' : '' }}" @if($activeTab === 'orders') aria-current="page" @endif>
                <span>Riwayat Pesanan</span>
                @if($sidebarOrderCount !== null)
                    <span>{{ $sidebarOrderCount }}</span>
                @endif
            </a>
        </li>
        <li>
            <a href="/profil/keamanan" class="{{ $activeTab === 'security' ? 'active' : '' }}" @if($activeTab === 'security') aria-current="page" @endif>
                <span>Keamanan &amp; Sandi</span>
            </a>
        </li>
        <li>
            <a href="/wishlist">
                <span>Wishlist</span>
                <span>{{ $sidebarWishlistCount }}</span>
            </a>
        </li>
    </ul>

    <div class="profile-signout-wrap">
        <form action="/keluar" method="POST">
            @csrf
            <button type="submit" class="profile-signout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7"/>
                    <path d="M10 12h10"/>
                    <path d="m17 9 3 3-3 3"/>
                </svg>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
