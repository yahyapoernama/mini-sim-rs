<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_dokters', function (Blueprint $table) {
            $table->id();
            $table->string('kode_dokter');
            $table->string('nama_dokter');
            $table->timestamps();
        });
        
        Schema::create('master_polis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_poli');
            $table->string('nama_poli');
            $table->timestamps();
        });
        
        Schema::create('master_penjamins', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penjamin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_penjamins');
        Schema::dropIfExists('master_polis');
        Schema::dropIfExists('master_dokters');
    }
};
