<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokPlatform extends Model
{
    protected $table = 'stok_platform';
    protected $primaryKey = 'id_stok';
    protected $guarded = [];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class, 'id_platform', 'id_platform');
    }
}
