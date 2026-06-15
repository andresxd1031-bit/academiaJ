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
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();           
            $table->string('apellidos_paterno', length:100);
            $table->string('apellidos_materno', length:100);
            $table->string('nombres', length:100);
            $table->integer('edad');
            $table->string('historia_clinica', length:100);
            $table->string('procedencia', length:100);
            $table->string('servicio', length:100);
            $table->string('fpp');
            $table->string('edad_gestacional');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
