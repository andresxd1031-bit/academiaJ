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
        Schema::create('resultados', function (Blueprint $table) {
            $table->id('id_resultado');
            $table->foreignId('id_muestra')->constrained('muestras')->onDelete('cascade');
            $table->foreignId('id_analisis')->constrained('analisis')->onDelete('cascade');
            $table->string('nombre_prueba'); // Ej: Hemograma, Leucocitos, Hemoglobina, etc.
            $table->string('valor');
            $table->string('unidad')->nullable(); // Ej: g/dL, mg/dL
            $table->string('rango_referencia')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
