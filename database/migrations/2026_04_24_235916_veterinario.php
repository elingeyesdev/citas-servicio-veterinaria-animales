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
        Schema::create('veterinario', function (Blueprint $table) 
        {
            $table->id('cod_vet');
            $table->String('nombre');
            $table->String('direccion');
            $table->String('apellidos');
            $table->String('correo');
            $table->String('telefono');
            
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
