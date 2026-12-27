<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pelanggan') && !Schema::hasColumn('pelanggan', 'remember_token')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->rememberToken()->after('password');
            });
        }

        if (Schema::hasTable('pengguna') && !Schema::hasColumn('pengguna', 'remember_token')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->rememberToken()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pelanggan') && Schema::hasColumn('pelanggan', 'remember_token')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->dropColumn('remember_token');
            });
        }

        if (Schema::hasTable('pengguna') && Schema::hasColumn('pengguna', 'remember_token')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropColumn('remember_token');
            });
        }
    }
};
