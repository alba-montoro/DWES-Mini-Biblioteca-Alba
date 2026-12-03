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
        Schema::create('autor', function (Blueprint $table) {
            $table->id();
            $table->String('nombre', 100);
            $table->String('apellidos', 150);
            $table->unique(['nombre', 'apellidos']); /* para que el par nombre y apellidos no se repita */
            $table->string('nacionalidad', 60)->nullable();
            $table->date('fecha_nacimiento'); /* El filtro anterior a hoy se pone en base.blade */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autor');
    }
};
