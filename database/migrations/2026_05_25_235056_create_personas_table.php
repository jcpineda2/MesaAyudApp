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
            $table->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();
            $table->string('numero_documento');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email');
            $table->string('telefono')->nullable();
            $table
                ->foreignId('departamento_id')
                ->nullable()
                ->constrained('departamentos')
                ->nullOnDelete();

            $table
                ->foreignId('cargo_id')
                ->nullable()
                ->constrained('cargos')
                ->nullOnDelete();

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
