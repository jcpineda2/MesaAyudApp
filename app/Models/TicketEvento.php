<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketEvento extends Model
{
    protected $table = 'ticket_eventos';

    protected $fillable = [
        'ticket_id',
        'tipo_evento_id',
        'usuario_id',
        'descripcion',
        'datos',
        'fecha_evento',
    ];


    protected function casts(): array
    {
        return [
            'datos' => 'array',
            'fecha_evento' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function tipoEvento(): BelongsTo
    {
        return $this->belongsTo(
            TipoEventoTicket::class,
            'tipo_evento_id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }
}
