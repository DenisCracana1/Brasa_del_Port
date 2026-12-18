<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Taules (mobles) del restaurant. Fem servir "dining_tables" per no
     * confondre-les amb les taules de la base de dades.
     */
    public function up(): void
    {
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();                 // T01, T02...
            $table->string('location', 50)->nullable();           // sala, terrassa... (opcional)
            $table->unsignedTinyInteger('min_capacity');          // no es pot modificar
            $table->unsignedTinyInteger('max_capacity');          // no es pot modificar
            $table->boolean('is_enabled')->default(true);         // habilitada / deshabilitada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dining_tables');
    }
};
