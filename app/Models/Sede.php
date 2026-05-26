<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sede extends Model
{
    protected $table = 'sedes';

    protected $fillable = [
        'nombre_sede',
        'organzacion_id',
        'direccion',
        'telefono',
        'email',
        'es_principal',
        'es_activa'
    ];

    protected function casts(): array
    {
        return [
            'es_principal' => 'boolean',
            'es_activa' => 'boolean',
        ];
    }

    protected function nombre_sede(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => ucfirst($value),
        );
    }

    public function organizacion() : BelongsTo{
        return $this->belongsTo(Organizacion::class);
    }
}
