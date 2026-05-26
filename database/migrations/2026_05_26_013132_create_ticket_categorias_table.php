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
        Schema::create('ticket_categorias', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();

            $table
                ->foreignId('categoria_padre_id')
                ->nullable()
                ->constrained('ticket_categorias')
                ->nullOnDelete();

            $table->string('nombre', 150);

            $table->unsignedTinyInteger('nivel')->default(1);
            $table->boolean('es_activa')->default(true);

            $table->timestamps();

            $table->unique(
                ['organizacion_id', 'categoria_padre_id', 'nombre'],
                'ticket_categorias_org_padre_nombre_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_categorias');
    }
};
