<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transaksis', function (Blueprint $table) {

            // Coba tambahkan FK (kalau sudah ada, skip)
            try {
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->cascadeOnDelete();
            } catch (\Exception $e) {
                // biar tidak error kalau FK sudah ada
            }

        });
    }

    public function down()
    {
        Schema::table('transaksi', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {}
        });
    }
};
