<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('analyses', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('sensor_id')->nullable();
        $table->string('type')->nullable(); // 'temperature'|'humidity'|'both'
        $table->timestamp('start_time')->nullable();
        $table->timestamp('end_time')->nullable();
        $table->json('summary')->nullable(); // guardamos el JSON devuelto
        $table->unsignedBigInteger('created_by')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
