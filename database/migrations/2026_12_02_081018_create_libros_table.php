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
        Schema::create('libro', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autor_id')->references('id')->on('autor')->onDelete('restrict');
            $table->string('titulo', 200);
            $table->string('isbn', 13)->unique();
            $table->unsignedSmallInteger('anio_publicacion'); /* El filtro entre 1000-actualidad se hace en otro archivo */
            $table->unsignedSmallInteger('paginas')->nullable(); /* El mínimo se especifica en base.blade */
            $table->string('sinopsis', 2000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libro');
    }
};
