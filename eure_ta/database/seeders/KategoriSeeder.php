<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'Hijab Paris',
            'Pashmina Viscose',
            'Pashmina Kaos',
            'Pashmina Instan',
            'Pashmina Bandana',
            'Segiempat Paris',
            'Scrunchies',
            'Accessories',
        ];

        foreach ($items as $item) {
            Kategori::updateOrCreate(['nama_kategori' => $item]);
        }
    }
}
