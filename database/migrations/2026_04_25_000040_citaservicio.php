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
        Schema::create('citaservicio', function (Blueprint $table) 
        {
            //$table->id('cod_ci');
            $table->unsignedBigInteger('cod_serv');
            $table->unsignedBigInteger('cod_ci');

            $table->date('motivo');
            $table->date('fecha');
            $table->UnsignedBigInteger('costo');
            $table->boolean('estado');

            
            $table->foreign('cod_serv')->references('cod_serv')->on('servicio')->onDelete('cascade');
            $table->foreign('cod_ci')->references('cod_ci')->on('cita')->onDelete('cascade');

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
