<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketEstadoHistorial extends Model
{
    protected $table = 'ticket_estado_historial';

    protected $fillable = [
        'ticket_id',
        'estado_anterior_id',
        'estado_nuevo_id',
        'cambiado_por_usuario_id',
        'comentario',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(
            TicketEstado::class,
            'estado_anterior_id'
        );
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(
            TicketEstado::class,
            'estado_nuevo_id'
        );
    }

    public function cambiadoPor(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'cambiado_por_usuario_id'
        );
    }
}
