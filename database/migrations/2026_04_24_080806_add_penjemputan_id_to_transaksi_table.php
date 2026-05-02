<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations
     */
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {

            // 🔥 TAMBAH KOLOM PENJEMPUTAN_ID
            $table->foreignId('penjemputan_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('penjemputan')
                  ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            // 🔥 HAPUS FOREIGN KEY DULU
            $table->dropForeign(['penjemputan_id']);

            // 🔥 HAPUS KOLOM
            $table->dropColumn('penjemputan_id');

        });
    }
};
