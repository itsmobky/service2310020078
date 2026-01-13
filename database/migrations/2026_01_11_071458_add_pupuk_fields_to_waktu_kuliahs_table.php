<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waktu_kuliahs', function (Blueprint $table) {
            $table->string('kode_pupuk', 5)->after('ruang');
            $table->string('nama_pupuk', 30)->after('kode_pupuk');
            $table->integer('jumlah')->after('nama_pupuk');
        });
    }

    public function down(): void
    {
        Schema::table('waktu_kuliahs', function (Blueprint $table) {
            $table->dropColumn(['kode_pupuk', 'nama_pupuk', 'jumlah']);
        });
    }
};
