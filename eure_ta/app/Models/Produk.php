<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $guarded = [];

    public function getFotoUrlAttribute(): string
    {
        $photo = trim((string) $this->foto);
        $fallback = 'images/products/eure-brown.jpg';

        if ($photo === '' || $photo === 'images/products/hijab-cokelat.png') {
            return asset($fallback);
        }

        if (filter_var($photo, FILTER_VALIDATE_URL)) {
            return $photo;
        }

        $path = ltrim($photo, '/');

        if (str_starts_with($path, 'public/storage/')) {
            $path = substr($path, strlen('public/'));
        } elseif (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        if (str_starts_with($path, 'storage/')) {
            $storagePath = substr($path, strlen('storage/'));

            return Storage::disk('public')->exists($storagePath)
                ? asset($path)
                : asset($fallback);
        }

        if (str_starts_with($path, 'images/')) {
            return is_file(public_path($path)) ? asset($path) : asset($fallback);
        }

        return Storage::disk('public')->exists($path)
            ? asset('storage/' . $path)
            : asset($fallback);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function stokPlatform(): HasMany
    {
        return $this->hasMany(StokPlatform::class, 'id_produk', 'id_produk');
    }

    public function wishlist(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'id_produk', 'id_produk');
    }

    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'id_produk', 'id_produk');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function stokWebsite()
    {
        return $this->stokPlatform()->whereHas('platform', function ($query) {
            $query->where('nama_platform', 'Website');
        });
    }
}
