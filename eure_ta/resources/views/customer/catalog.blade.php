@extends('layouts.customer')

@section('title', ucwords($categoryTitle) . ' | EURE')

@section('content')
@php
    $currentSort = $sort ?? request()->query('sort', 'terbaru');
    $currentAvailability = $availability ?? request()->query('ketersediaan', 'all');
@endphp

<section aria-labelledby="colTitle">
    <div class="collection-header">
        <h1 class="section-title" id="colTitle">{{ strtolower($categoryTitle) }}</h1>

        <form action="/katalog" method="GET" class="collection-toolbar" id="catalogFilterForm">
            @if(request()->filled('koleksi'))
                <input type="hidden" name="koleksi" value="{{ request()->query('koleksi') }}">
            @endif
            @if(request()->filled('kategori'))
                <input type="hidden" name="kategori" value="{{ request()->query('kategori') }}">
            @endif
            @if(request()->filled('kategori_nama'))
                <input type="hidden" name="kategori_nama" value="{{ request()->query('kategori_nama') }}">
            @endif
            @if(request()->filled('q'))
                <input type="hidden" name="q" value="{{ request()->query('q') }}">
            @endif

            <div class="toolbar-left">
                <select name="ketersediaan" id="availabilityFilter" class="toolbar-select" aria-label="Availability" onchange="this.form.submit()">
                    <option value="all" @selected($currentAvailability === 'all')>Availability: All</option>
                    <option value="in-stock" @selected($currentAvailability === 'in-stock')>In Stock</option>
                </select>
            </div>

            <div class="toolbar-right">
                <select name="sort" id="sortSelect" class="toolbar-select" aria-label="Sort" onchange="this.form.submit()">
                    <option value="terbaru" @selected($currentSort === 'terbaru')>Sort: Featured</option>
                    <option value="harga-terendah" @selected($currentSort === 'harga-terendah')>Price: Low to High</option>
                    <option value="harga-tertinggi" @selected($currentSort === 'harga-tertinggi')>Price: High to Low</option>
                </select>
            </div>
        </form>
    </div>

    <div class="section" style="padding-top: 28px; padding-bottom: 72px;">
        @if($products->isNotEmpty())
            <div class="product-grid" id="collectionGrid">
                @foreach($products as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="state-empty">
                <h2>Belum ada produk ditemukan</h2>
                <p>Tidak ada produk yang sesuai filter saat ini.</p>
                <a href="/katalog" class="btn-blush" style="max-width: 220px;">Lihat Semua Produk</a>
            </div>
        @endif
    </div>
</section>
@endsection
