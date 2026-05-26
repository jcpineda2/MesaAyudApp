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
        Schema::create('ticket_comentarios', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table
                ->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table
                ->foreignId('persona_id')
                ->nullable()
                ->constrained('personas')
                ->nullOnDelete();

            $table
                ->foreignId('tipo_comentario_id')
                ->constrained('tipos_comentario')
                ->restrictOnDelete();

            $table->longText('comentario');

            $table->boolean('es_interno')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index('ticket_id');
            $table->index('usuario_id');
            $table->index('persona_id');
            $table->index('tipo_comentario_id');
            $table->index('es_interno');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_comentarios');
    }
};
