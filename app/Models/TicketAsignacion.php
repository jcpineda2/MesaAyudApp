<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketAsignacion extends Model
{
    protected $table = 'ticket_asignaciones';

    protected $fillable = [
        'ticket_id',
        'equipo_soporte_id',
        'tecnico_usuario_id',
        'asignado_por_usuario_id',
        'fecha_asignacion',
        'fecha_liberacion',
        'motivo_liberacion',
        'es_asignacion_actual',
    ];

    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'datetime',
            'fecha_liberacion' => 'datetime',
            'es_asignacion_actual' => 'boolean',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function equipoSoporte(): BelongsTo
    {
        return $this->belongsTo(EquipoSoporte::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'tecnico_usuario_id');
    }

    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'asignado_por_usuario_id');
    }
}
