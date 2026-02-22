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
        Schema::create('cultivos_camas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_siembra');
            $table->date('fecha_cosecha');
            $table->string('ubicacion_cama', 50);
            $table->unsignedBigInteger('cultivo_id');
            $table->unsignedBigInteger('cama_id');
            $table->timestamps();

            $table->foreign('cultivo_id')->references('id')->on('cultivos');
            $table->foreign('cama_id')->references('id')->on('camas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cultivos_camas');
    }
};
