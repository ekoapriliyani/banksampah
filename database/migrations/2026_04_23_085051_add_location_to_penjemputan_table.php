<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penjemputan', function (Blueprint $table) {

            // cek dulu sebelum tambah kolom
            if (!Schema::hasColumn('penjemputan', 'latitude')) {
                $table->string('latitude')->nullable();
            }

            if (!Schema::hasColumn('penjemputan', 'longitude')) {
                $table->string('longitude')->nullable();
            }

        });
    }

    public function down()
    {
        Schema::table('penjemputan', function (Blueprint $table) {

            if (Schema::hasColumn('penjemputan', 'latitude')) {
                $table->dropColumn('latitude');
            }

            if (Schema::hasColumn('penjemputan', 'longitude')) {
                $table->dropColumn('longitude');
            }

        });
    }
};