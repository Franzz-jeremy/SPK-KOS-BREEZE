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
    Schema::create('a_h_p_results', function (Blueprint $table) {
        $table->id();
        $table->decimal('cr_value', 8, 4); // Nilai CR, e.g., 0.0850
        $table->json('bobot_kriteria');    // Menyimpan array bobot (JSON)
        $table->json('ranking_hasil');     // Menyimpan array ranking (JSON)
        $table->timestamp('calculated_at'); // Kapan perhitungan ini dilakukan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('a_h_p_results');
    }
};
