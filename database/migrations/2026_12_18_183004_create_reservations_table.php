<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('locator', 12)->unique();              // localitzador únic

            // Referències. nullOnDelete: si s'esborra el client, la taula o el torn,
            // la reserva NO s'esborra (es queda a null i conserva les dades copiades).
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dining_table_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();

            // Interval real de la reserva (data i hora completes: pot acabar l'endemà)
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedSmallInteger('party_size');           // comensals

            // Dades de contacte obligatòries (es conserven a la reserva)
            $table->string('customer_name');
            $table->string('customer_surname');
            $table->string('customer_email');
            $table->string('customer_phone', 20);

            // Còpia de la taula i del torn en el moment de reservar (històric)
            $table->string('table_name', 20)->nullable();
            $table->unsignedTinyInteger('table_min_capacity')->nullable();
            $table->unsignedTinyInteger('table_max_capacity')->nullable();
            $table->string('shift_name', 50)->nullable();

            $table->string('status', 20)->default('confirmed');   // confirmed | cancelled | no_show
            $table->string('source', 20)->default('web');         // web | platform
            $table->timestamps();

            // Accelera la cerca de solapaments per taula
            $table->index(['dining_table_id', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
