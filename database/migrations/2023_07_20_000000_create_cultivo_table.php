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
        Schema::create('cultivos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('descripcion', 200);
            $table->string('min_humedad', 20);
            $table->string('max_humedad', 20);
            $table->string('min_luminosidad', 20);
            $table->string('max_luminosidad', 20);
            $table->string('min_temperatura', 20);
            $table->string('max_temperatura', 20);
            $table->string('tiempo_crecimiento', 50);
            $table->string('tiempo_vida', 50);
            $table->string('tipo_sembrado', 50);
            $table->string('imagen', 50);
            $table->unsignedBigInteger('tipo_cultivo_id');
            $table->timestamps();

            $table->foreign('tipo_cultivo_id')->references('id')->on('tipos_cultivos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cultivos');
    }
};
