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
        Schema::create('tarea_dataexten', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tarea_data_id');
            $table->string('titulo'); 
            $table->text('descripcion');
            $table->string('aux1', 50)->default(''); 
            $table->foreign('tarea_data_id')->references('id')->on('tarea_data')->onDelete('cascade');
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarea_dataexten');
    }
};
