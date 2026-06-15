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
        Schema::create('muestras', function (Blueprint $table) {
        $table->id('id_muestra');
        $table->unsignedBigInteger('id_paciente');
        $table->date('fecha_toma');
        $table->time('hora_toma');
        $table->string('turno', 10);
        $table->date('fecha_entrega');
        $table->foreignId('id_paciente')->constrained('pacientes')->onDelete('cascade');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muestras');
    }
};
