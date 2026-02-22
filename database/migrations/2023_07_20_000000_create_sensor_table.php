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
        Schema::create('sensores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->bigInteger('numero_serie');
            $table->string('modelo', 50);
            $table->string('descripcion', 200);
            $table->string('topic', 50);
            $table->unsignedBigInteger('tipo_sensor_id');
            $table->unsignedBigInteger('estado_id');
            $table->timestamps();

            $table->foreign('tipo_sensor_id')->references('id')->on('tipos_sensores');
            $table->foreign('estado_id')->references('id')->on('estados');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensores');
    }
};
