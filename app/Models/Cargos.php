<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cargos extends Model
{
    protected $table = 'cargos';

    protected $fillable = [
        'organzacion_id',
        'nombre_cargo',
        'es_activo'
    ];

    protected function casts(): array
    {
        return [
            'es_activo' => 'boolean',
        ];
    }

    protected function nombre_cargo(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => ucfirst($value),
        );
    }

    public function organizacion():BelongsTo{
        return $this->belongsTo(Organizacion::class);
    }
}
