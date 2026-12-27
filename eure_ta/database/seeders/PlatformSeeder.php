<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Website', 'Shopee', 'WhatsApp'] as $item) {
            Platform::updateOrCreate(['nama_platform' => $item]);
        }
    }
}
