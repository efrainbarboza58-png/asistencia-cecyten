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
    Schema::create('asistencias', function (Blueprint $table) {

        $table->id();

        $table->foreignId('alumno_id');

        $table->date('fecha');

        $table->enum('estatus',[
            'Presente',
            'Retardo',
            'Ausente'
        ]);

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
