<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketEstado extends Model
{
    protected $table = 'ticket_estados';

    protected $fillable = [
        'codigo',
        'nombre',
        'es_estado_final',
        'orden',
        'es_activo',
    ];


    protected function casts(): array
    {
        return [
            'es_estado_final' => 'boolean',
            'es_activo' => 'boolean',
            'orden' => 'integer',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'estado_id');
    }

    public function historialesComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(TicketEstadoHistorial::class, 'estado_anterior_id');
    }

    public function historialesComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(TicketEstadoHistorial::class, 'estado_nuevo_id');
    }
}
