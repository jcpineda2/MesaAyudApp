<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
     protected $table = 'roles';

    protected $fillable = [
        'nombre_rol',
        'es_activo'
    ];

    protected function casts(): array
    {
        return [
            'es_activo' => 'boolean',
        ];
    }

    protected function nombre_rol(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => ucfirst($value),
        );
    }
}
