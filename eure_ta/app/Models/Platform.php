<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Platform extends Model
{
    protected $table = 'platform';
    protected $primaryKey = 'id_platform';
    protected $guarded = [];

    public function stokPlatform(): HasMany
    {
        return $this->hasMany(StokPlatform::class, 'id_platform', 'id_platform');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_platform', 'id_platform');
    }
}
