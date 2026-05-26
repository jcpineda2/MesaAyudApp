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
        Schema::create('equipo_usuario', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('equipo_soporte_id')
                ->constrained('equipos_soporte')
                ->cascadeOnDelete();

            $table
                ->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            $table->boolean('es_lider')->default(false);
            $table->boolean('es_activo')->default(true);

            $table->unique(
                ['equipo_soporte_id', 'usuario_id'],
                'equipo_usuario_unique'
            );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipo_usuario');
    }
};
