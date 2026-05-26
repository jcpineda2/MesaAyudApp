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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 50)->unique();

            $table
                ->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->restrictOnDelete();

            $table
                ->foreignId('sede_id')
                ->nullable()
                ->constrained('sedes')
                ->nullOnDelete();

            $table
                ->foreignId('departamento_id')
                ->nullable()
                ->constrained('departamentos')
                ->nullOnDelete();

            $table
                ->foreignId('solicitante_persona_id')
                ->constrained('personas')
                ->restrictOnDelete();

            $table
                ->foreignId('creado_por_usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table
                ->foreignId('tipo_id')
                ->constrained('ticket_tipos')
                ->restrictOnDelete();

            $table
                ->foreignId('categoria_id')
                ->nullable()
                ->constrained('ticket_categorias')
                ->nullOnDelete();

            $table
                ->foreignId('estado_id')
                ->constrained('ticket_estados')
                ->restrictOnDelete();

            $table
                ->foreignId('prioridad_id')
                ->constrained('ticket_prioridades')
                ->restrictOnDelete();

            $table
                ->foreignId('impacto_id')
                ->nullable()
                ->constrained('ticket_impactos')
                ->nullOnDelete();

            $table
                ->foreignId('urgencia_id')
                ->nullable()
                ->constrained('ticket_urgencias')
                ->nullOnDelete();

            $table->string('asunto', 200);
            $table->longText('descripcion');

            $table->timestamp('fecha_apertura')->useCurrent();
            $table->timestamp('fecha_primera_respuesta')->nullable();
            $table->timestamp('fecha_resolucion')->nullable();
            $table->timestamp('fecha_cierre')->nullable();
            $table->timestamp('fecha_cancelacion')->nullable();

            $table->boolean('es_reabierto')->default(false);
            $table->unsignedSmallInteger('cantidad_reaperturas')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index('codigo');
            $table->index('organizacion_id');
            $table->index('sede_id');
            $table->index('departamento_id');
            $table->index('solicitante_persona_id');
            $table->index('creado_por_usuario_id');
            $table->index('estado_id');
            $table->index('prioridad_id');
            $table->index('fecha_apertura');
            $table->index('fecha_cierre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
