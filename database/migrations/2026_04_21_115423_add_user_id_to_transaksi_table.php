<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Tambah kolom user_id jika belum ada
        if (!Schema::hasColumn('transaksis', 'user_id')) {
            Schema::table('transaksis', function (Blueprint $table) {
                $table->foreignId('user_id')
                      ->nullable() // penting biar tidak error data lama
                      ->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Hapus kolom jika ada
        if (Schema::hasColumn('transaksi', 'user_id')) {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
