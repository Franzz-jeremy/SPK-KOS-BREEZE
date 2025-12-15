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
    Schema::create('kos', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kos');
        // Kolom kriteria yang sudah dinormalisasi (0-1)
        $table->float('harga')->default(0); 
        $table->float('jarak')->default(0); 
        $table->float('fasilitas')->default(0); 
        $table->float('keamanan')->default(0); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
