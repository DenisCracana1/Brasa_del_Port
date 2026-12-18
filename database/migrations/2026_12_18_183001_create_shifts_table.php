<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Torns de reserva. Es repeteixen cada dia d'obertura.
     */
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->nullable();               // Dinar, Sopar 1... (opcional)
            $table->time('start_time');                           // no es pot modificar
            $table->unsignedSmallInteger('duration_minutes');     // no es pot modificar
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
