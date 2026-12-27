<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_platform', function (Blueprint $table) {
            $table->id('id_stok');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->foreignId('id_platform')->constrained('platform', 'id_platform');
            $table->integer('jumlah_stok')->default(0);
            $table->timestamps();
            $table->unique(['id_produk', 'id_platform']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_platform');
    }
};
