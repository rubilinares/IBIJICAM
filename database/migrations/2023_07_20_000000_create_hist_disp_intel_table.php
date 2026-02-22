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
        Schema::create('histos_disps_intels', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->time('hora');
            $table->string('valor', 50);
            $table->unsignedBigInteger('disp_intel_id');
            $table->timestamps();

            $table->foreign('disp_intel_id')->references('id')->on('disps_intels');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histos_disps_intels');
    }
};
