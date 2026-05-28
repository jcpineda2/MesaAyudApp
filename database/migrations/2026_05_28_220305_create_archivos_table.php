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
        Schema::create('archivos', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_original', 255);
            $table->string('nombre_almacenado', 255);
            $table->string('ruta', 500);

            $table->string('mime_type', 150)->nullable();
            $table->string('extension', 20)->nullable();

            $table->unsignedBigInteger('tamano_bytes')->default(0);

            $table
                ->foreignId('subido_por_usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('nombre_original');
            $table->index('nombre_almacenado');
            $table->index('extension');
            $table->index('mime_type');
            $table->index('subido_por_usuario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivos');
    }
};
