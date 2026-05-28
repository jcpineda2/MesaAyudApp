<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEventoTicket extends Model
{
    protected $table = 'tipos_evento_ticket';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'es_activo',
    ];

    protected $casts = [
        'es_activo' => 'boolean',
    ];

    public function eventos(): HasMany
    {
        return $this->hasMany(TicketEvento::class, 'tipo_evento_id');
    }
}
