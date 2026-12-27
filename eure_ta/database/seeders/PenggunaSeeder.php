<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'admin@eure.id'],
            [
                'nama' => 'Admin EURE',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        Pengguna::updateOrCreate(
            ['email' => 'pemilik@eure.id'],
            [
                'nama' => 'Pemilik EURE',
                'username' => 'pemilik',
                'password' => Hash::make('pemilik123'),
                'role' => 'pemilik',
            ]
        );
    }
}
