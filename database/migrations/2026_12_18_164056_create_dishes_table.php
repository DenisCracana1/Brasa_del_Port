<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();

            // Cada plat pertany a una categoria (relació 1:N).
            // restrictOnDelete: la BD no deixa esborrar una categoria que tingui plats.
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);                // 999999.99 com a màxim
            $table->text('allergens')->nullable();         // al·lèrgens i info alimentària
            $table->string('photo')->nullable();           // ruta dins storage/app/public
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
