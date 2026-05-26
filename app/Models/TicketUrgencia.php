<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketUrgencia extends Model
{
    protected $table = 'ticket_urgencias';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'nivel',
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
        return $this->hasMany(Ticket::class, 'urgencia_id');
    }
}
