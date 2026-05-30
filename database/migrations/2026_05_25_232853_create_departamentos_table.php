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
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();

            $table->foreignId('sede_id')
                ->constrained('sedes')
                ->cascadeOnDelete()->nullable();

            $table->foreignId('departamento_padre_id')
                ->nullable()
                ->constrained('departamentos')
                ->cascadeOnDelete();

            $table->string('nombre')->nullable();
            $table->string('descripcion')->nullable();
            $table->boolean('es_activo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departamentos');
    }
};
