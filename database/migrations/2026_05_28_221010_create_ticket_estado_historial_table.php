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
        Schema::create('ticket_estado_historial', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table
                ->foreignId('estado_anterior_id')
                ->nullable()
                ->constrained('ticket_estados')
                ->nullOnDelete();

            $table
                ->foreignId('estado_nuevo_id')
                ->constrained('ticket_estados')
                ->restrictOnDelete();

            $table
                ->foreignId('cambiado_por_usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->text('comentario')->nullable();
            $table->timestamps();

            $table->index('ticket_id');
            $table->index('estado_anterior_id');
            $table->index('estado_nuevo_id');
            $table->index('cambiado_por_usuario_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_estado_historial');
    }
};
