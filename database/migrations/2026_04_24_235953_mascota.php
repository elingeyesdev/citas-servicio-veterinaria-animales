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
        //
        Schema::create('mascota', function (Blueprint $table) 
        {
            $table->id('cod_mas');
            $table->String('nombre');
            $table->String('especie');
            $table->date('fecha_nac');
            $table->UnsignedBigInteger('peso');

            $table->UnsignedBigInteger('cod_cli');
            $table->foreign('cod_cli')->references('cod_cli')->on('cliente')->onDelete('cascade');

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
