<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waktu_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->string('id_waktu');
            $table->string('ruang');
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waktu_kuliahs');
    }
};
