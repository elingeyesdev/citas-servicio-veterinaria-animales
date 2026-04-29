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
        Schema::create('citapago', function (Blueprint $table) 
        {
            $table->unsignedBigInteger('cod_cita');
            $table->unsignedBigInteger('cod_pago');

            $table->foreign('cod_cita')->references('cod_ci')->on('cita')->onDelete('cascade');
            $table->foreign('cod_pago')->references('cod_pago')->on('pago')->onDelete('cascade');
            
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
