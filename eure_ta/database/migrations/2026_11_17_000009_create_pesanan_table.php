<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('kode_pesanan', 20)->unique();
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggan', 'id_pelanggan')->nullOnDelete();
            $table->string('nama_penerima');
            $table->string('no_hp_penerima');
            $table->text('alamat_pengiriman');
            $table->foreignId('id_platform')->constrained('platform', 'id_platform');
            $table->date('tanggal');
            $table->decimal('total_harga', 12, 2);
            $table->decimal('ongkos_kirim', 10, 2)->default(0);
            $table->string('kurir')->nullable();
            $table->string('no_resi')->nullable();
            $table->enum('status_pesanan', ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
