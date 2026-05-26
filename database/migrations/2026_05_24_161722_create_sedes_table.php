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
        Schema::create('sedes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_sede')->unique();
            $table->foreignId('organizacion_id')
                ->constrained('organizaciones')
                ->cascadeOnDelete();
            $table->string('direccion')->nullable();
            $table->string('telefono');
            $table->stirng('email')->nullable();
            $table->boolean('es_principal');
            $table->boolean('es_activa')->default('true');
            $table->$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sedes');
    }
};
