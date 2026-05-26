<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoComentario extends Model
{
    protected $table = 'tipos_comentario';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'es_activo',
    ];

    protected function casts(): array
    {
        return [

            'es_activo' => 'boolean',
        ];
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(TicketComentario::class, 'tipo_comentario_id');
    }
}
