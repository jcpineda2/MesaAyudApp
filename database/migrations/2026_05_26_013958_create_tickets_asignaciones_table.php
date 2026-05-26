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
        Schema::create('ticket_asignaciones', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table
                ->foreignId('equipo_soporte_id')
                ->nullable()
                ->constrained('equipos_soporte')
                ->nullOnDelete();

            $table
                ->foreignId('tecnico_usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table
                ->foreignId('asignado_por_usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamp('fecha_asignacion')->useCurrent();
            $table->timestamp('fecha_liberacion')->nullable();

            $table->text('motivo_liberacion')->nullable();

            $table->boolean('es_asignacion_actual')->default(true);

            $table->timestamps();

            $table->index('ticket_id');
            $table->index('equipo_soporte_id');
            $table->index('tecnico_usuario_id');
            $table->index('asignado_por_usuario_id');
            $table->index('fecha_asignacion');
            $table->index('es_asignacion_actual');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_asignaciones');
    }
};
