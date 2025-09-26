<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cuadrillas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cuadrilla'); // nombre de la cuadrilla
            $table->foreignId('supervisor_id')->constrained('usuarios')->onDelete('cascade'); // supervisor de la cuadrilla
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuadrillas');
    }
};