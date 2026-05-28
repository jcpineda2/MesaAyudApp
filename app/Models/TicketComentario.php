<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketComentario extends Model
{
    use SoftDeletes;

    protected $table = 'ticket_comentarios';

    protected $fillable = [
        'ticket_id',
        'usuario_id',
        'persona_id',
        'tipo_comentario_id',
        'comentario',
        'es_interno',
    ];

    protected $casts = [
        'es_interno' => 'boolean',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function tipoComentario(): BelongsTo
    {
        return $this->belongsTo(TipoComentario::class, 'tipo_comentario_id');
    }

    public function archivos(): BelongsToMany
    {
        return $this->belongsToMany(
            Archivo::class,
            'comentario_archivos',
            'ticket_comentario_id',
            'archivo_id'
        )->withTimestamps();
    }
}
