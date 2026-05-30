<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategoria extends Model
{
    use HasFactory;

    protected $table = 'ticket_categorias';

    protected $fillable = [
        'organizacion_id',
        'categoria_padre_id',
        'nombre',
        'descripcion',
        'nivel',
        'es_activa',
    ];


    protected function casts(): array
    {
        return [
            'nivel' => 'integer',
            'es_activa' => 'boolean',
        ];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function categoriaPadre(): BelongsTo
    {
        return $this->belongsTo(
            TicketCategoria::class,
            'categoria_padre_id'
        );
    }

    public function subcategorias(): HasMany
    {
        return $this->hasMany(
            TicketCategoria::class,
            'categoria_padre_id'
        );
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'categoria_id');
    }
}
