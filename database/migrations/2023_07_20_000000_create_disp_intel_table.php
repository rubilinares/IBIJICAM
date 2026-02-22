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
        Schema::create('disps_intels', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('modelo', 50);
            $table->string('descripcion', 200);
            $table->string('alcance', 50);
            $table->string('topic', 50);
            $table->unsignedBigInteger('tipo_disp_intel_id');
            $table->unsignedBigInteger('cama_id');
            $table->unsignedBigInteger('estado_id');
            $table->timestamps();

            $table->foreign('tipo_disp_intel_id')->references('id')->on('tipos_disps_intels');
            $table->foreign('cama_id')->references('id')->on('camas');
            $table->foreign('estado_id')->references('id')->on('estados');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disps_intels');
    }
};
