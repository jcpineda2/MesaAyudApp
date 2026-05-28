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
        Schema::create('ticket_archivos', function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table
                ->foreignId('archivo_id')
                ->constrained('archivos')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(
                ['ticket_id', 'archivo_id'],
                'ticket_archivos_ticket_archivo_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_archivos');
    }
};
