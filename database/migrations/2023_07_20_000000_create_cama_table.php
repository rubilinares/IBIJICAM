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
        Schema::create('camas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('largo', 20);
            $table->string('ancho', 20);
            $table->unsignedBigInteger('invernadero_id');
            $table->timestamps();

            $table->foreign('invernadero_id')->references('id')->on('invernaderos')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camas');
    }
};
