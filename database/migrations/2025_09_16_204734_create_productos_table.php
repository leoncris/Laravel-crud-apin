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
         Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre',);
            $table->boolean('activo');
            $table->double('precio');
            $table->string('clase_abc',20);
            $table->string('id_impuesto',20);
            $table->string('cuenta_contable',30);
            $table->dateTime('fecha_creacion');
            $table->string('usuario_creacion',50);
            $table->dateTime('fecha_ult_modi');
            $table->string('usuario_ult_modi',50);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
