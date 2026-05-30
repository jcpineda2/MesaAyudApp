<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EquipoSoporte extends Model
{
    use HasFactory;

    protected $table = 'equipos_soporte';


    protected $fillable = [
        'organizacion_id',
        'departamento_id',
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

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'equipo_usuario',
            'equipo_soporte_id',
            'usuario_id'
        )
            ->withPivot([
                'es_lider',
                'es_activo',
            ])
            ->withTimestamps();
    }
}
