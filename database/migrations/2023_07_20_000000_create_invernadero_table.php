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
        Schema::create('invernaderos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('longitud', 20);
            $table->string('latitud', 20);
            $table->string('ancho', 20);
            $table->string('alto', 20);
            $table->string('largo', 20);
            $table->string('descripcion', 200);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invernaderos');
    }
};
