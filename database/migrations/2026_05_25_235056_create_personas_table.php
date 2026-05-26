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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organzacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();
            $table->string('numero_documento');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email');
            $table->string('telefono');
            $table->foreignId('departamento_id')
                ->constrained('departamentos')
                ->cascadeOnDelete();
            $table->foreignId('cargo_id')
                ->constrained('cargos')
                ->cascadeOnDelete();
            $table->boolean('es_activo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
