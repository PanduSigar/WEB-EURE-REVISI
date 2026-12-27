<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\StokPlatform;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriIds = Kategori::pluck('id_kategori', 'nama_kategori');
        $platformIds = Platform::pluck('id_platform', 'nama_platform');

        $produk = [
            ['nama_produk' => 'Luna Everyday Hijab', 'harga' => 99000, 'kategori' => 'Hijab Paris', 'foto' => 'images/products/eure-charcoal.jpg'],
            ['nama_produk' => 'Velvet Pashmina Premium', 'harga' => 140000, 'kategori' => 'Pashmina Viscose', 'foto' => 'images/products/eure-burgundy.jpg'],
            ['nama_produk' => 'Boardwalk Kaos Basic', 'harga' => 125000, 'kategori' => 'Pashmina Kaos', 'foto' => 'images/products/eure-brown.jpg'],
            ['nama_produk' => 'Noir Instan Elegance', 'harga' => 135000, 'kategori' => 'Pashmina Instan', 'foto' => 'images/products/eure-black.jpg'],
            ['nama_produk' => 'Bandana Noir Classic', 'harga' => 79000, 'kategori' => 'Pashmina Bandana', 'foto' => 'images/products/eure-camel.jpg', 'is_new_arrival' => false],
            ['nama_produk' => 'Paris Segiempat Charcoal', 'harga' => 75000, 'kategori' => 'Segiempat Paris', 'foto' => 'images/products/eure-charcoal.jpg', 'is_new_arrival' => false],
            ['nama_produk' => 'Scrunchies Dusty Rose', 'harga' => 35000, 'kategori' => 'Scrunchies', 'foto' => 'images/products/eure-dusty-rose.jpg', 'is_new_arrival' => false],
        ];

        $colors = [
            ['name' => 'Charcoal', 'foto' => 'images/products/eure-charcoal.jpg'],
            ['name' => 'Burgundy', 'foto' => 'images/products/eure-burgundy.jpg'],
            ['name' => 'Brown', 'foto' => 'images/products/eure-brown.jpg'],
            ['name' => 'Dusty Rose', 'foto' => 'images/products/eure-dusty-rose.jpg'],
            ['name' => 'Camel', 'foto' => 'images/products/eure-camel.jpg'],
            ['name' => 'Black', 'foto' => 'images/products/eure-black.jpg'],
        ];
        $categoryPrefixes = [
            'Hijab Paris' => 'Paris',
            'Pashmina Viscose' => 'Viscose',
            'Pashmina Instan' => 'Instant',
            'Pashmina Kaos' => 'Kaos',
        ];

        foreach ($categoryPrefixes as $category => $prefix) {
            foreach ($colors as $color) {
                $produk[] = [
                    'nama_produk' => $prefix.' '.$color['name'],
                    'harga' => 69000,
                    'kategori' => $category,
                    'foto' => $color['foto'],
                    'is_new_arrival' => false,
                    'is_best_seller' => false,
                ];
            }
        }

        foreach ($produk as $item) {
            $model = Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'id_kategori' => $kategoriIds[$item['kategori']],
                    'harga' => $item['harga'],
                    'deskripsi' => 'Produk premium EURE.',
                    'foto' => $item['foto'],
                    'is_active' => true,
                    'is_new_arrival' => $item['is_new_arrival'] ?? true,
                    'is_best_seller' => $item['is_best_seller'] ?? in_array($item['nama_produk'], [
                        'Velvet Pashmina Premium',
                        'Luna Everyday Hijab',
                        'Boardwalk Kaos Basic',
                        'Noir Instan Elegance',
                        'Viscose Burgundy',
                        'Paris Charcoal',
                    ]),
                ]
            );

            foreach ($platformIds as $platformId) {
                StokPlatform::updateOrCreate(
                    ['id_produk' => $model->id_produk, 'id_platform' => $platformId],
                    ['jumlah_stok' => 25]
                );
            }
        }
    }
}
