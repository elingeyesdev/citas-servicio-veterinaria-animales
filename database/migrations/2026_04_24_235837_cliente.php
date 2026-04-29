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
        Schema::create('cliente', function (Blueprint $table) 
        {
            $table->id('cod_cli');
            $table->String('nombre');
            $table->String('apellidos');
            $table->String('direccion');
            $table->String('correo');
            $table->String('telefono');
            $table->UnsignedBigInteger('estado');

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
