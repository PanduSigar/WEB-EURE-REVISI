<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::updateOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'nama' => 'Pelanggan Demo',
                'password' => Hash::make('pelanggan123'),
                'no_hp' => '+628123456789',
                'alamat' => 'Jl. Demo No. 1',
                'status' => 'aktif',
            ]
        );
    }
}
