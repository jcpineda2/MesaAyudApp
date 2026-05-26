<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketPrioridad extends Model
{
    protected $table = 'ticket_prioridades';

    protected $fillable = [
        'codigo',
        'nombre',
        'nivel',
        'color',
        'es_activo',
    ];

    protected function casts(): array
    {
        return [
            'nivel' => 'integer',
            'es_activo' => 'boolean',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'prioridad_id');
    }
}
