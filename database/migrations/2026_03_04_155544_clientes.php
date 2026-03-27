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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->String('nombre');
            $table->String('apellido');
            $table->String('telefono',10)->nullable();
            $table->String('email')->nullable();
            $table->string('tipo_pago');
            $table->timestamps();
            $table->string('tipo_membresia')->after('tipo_pago');
            $table->date('fecha_inicio')->after('tipo_membresia');
            $table->date('fecha_vencimiento')->after('fecha_inicio');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
