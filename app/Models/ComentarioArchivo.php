<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComentarioArchivo extends Model
{
    protected $table = 'comentario_archivos';

    protected $fillable = [
        'ticket_comentario_id',
        'archivo_id',
    ];

    public function comentario(): BelongsTo
    {
        return $this->belongsTo(
            TicketComentario::class,
            'ticket_comentario_id'
        );
    }

    public function archivo(): BelongsTo
    {
        return $this->belongsTo(Archivo::class);
    }
}
