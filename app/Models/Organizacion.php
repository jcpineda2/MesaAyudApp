<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Organizacion extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizacionFactory> */
    use HasFactory;

    protected $table = 'organizaciones';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'sitio_web',
        'es_activa',
    ];

    protected function casts(): array
    {
        return [
            'es_activa' => 'boolean',
        ];
    }

    protected function nombre(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => ucfirst($value),
        );
    }


    public function sedes():HasMany{
        return $this->hasMany(Sede::class);
    }
}
