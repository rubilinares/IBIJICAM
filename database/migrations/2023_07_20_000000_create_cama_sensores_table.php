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
        Schema::create('camas_sensores', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_instalacion');
            $table->unsignedBigInteger('cama_id');
            $table->unsignedBigInteger('sensor_id');
            $table->timestamps();

            $table->foreign('cama_id')->references('id')->on('camas');
            $table->foreign('sensor_id')->references('id')->on('sensores');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camas_sensores');
    }
};
