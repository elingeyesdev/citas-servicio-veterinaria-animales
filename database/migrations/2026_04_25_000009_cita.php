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
            Schema::create('cita', function (Blueprint $table) {
            $table->id('cod_ci');
            $table->string('motivo'); // motivo como texto
            $table->date('fecha');
            $table->unsignedBigInteger('costo');
            $table->boolean('estado');

            $table->unsignedBigInteger('cod_vet');
            $table->unsignedBigInteger('cod_mas');

            $table->foreign('cod_vet')->references('cod_vet')->on('veterinario')->onDelete('cascade');
            $table->foreign('cod_mas')->references('cod_mas')->on('mascota')->onDelete('cascade');
            
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
