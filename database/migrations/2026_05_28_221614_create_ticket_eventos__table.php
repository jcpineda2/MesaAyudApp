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
        Schema::create('ticket_eventos', function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table
                ->foreignId('tipo_evento_id')
                ->constrained('tipos_evento_ticket')
                ->restrictOnDelete();

            $table
                ->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->text('descripcion');

            $table->json('datos')->nullable();
            $table->timestamp('fecha_evento')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_eventos');
    }
};
