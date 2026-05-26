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
        Schema::create('equipos_soporte', function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();

            $table
                ->foreignId('departamento_id')
                ->nullable()
                ->constrained('departamentos')
                ->nullOnDelete();

            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();

            $table->boolean('es_activo')->default(true);
            $table->timestamps();

            $table->unique(
                ['organizacion_id', 'nombre'],
                'equipos_soporte_organizacion_nombre_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos_soporte');
    }
};
