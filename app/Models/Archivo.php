<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Archivo extends Model
{

    protected $table = 'archivos';

    protected $fillable = [
        'nombre_original',
        'nombre_almacenado',
        'ruta',
        'mime_type',
        'extension',
        'tamano_bytes',
        'subido_por_usuario_id',
    ];

    protected function casts(): array
    {
        return [
            'tamano_bytes' => 'integer',
        ];
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'subido_por_usuario_id');
    }

    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(
            Ticket::class,
            'ticket_archivos',
            'archivo_id',
            'ticket_id'
        )->withTimestamps();
    }

    public function comentarios(): BelongsToMany
    {
        return $this->belongsToMany(
            TicketComentario::class,
            'comentario_archivos',
            'archivo_id',
            'ticket_comentario_id'
        )->withTimestamps();
    }
}
