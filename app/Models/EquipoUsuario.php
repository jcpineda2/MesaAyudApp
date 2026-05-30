<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoUsuario extends Model
{
    use HasFactory;

    protected $table = 'equipo_usuario';

    protected $fillable = [
        'equipo_soporte_id',
        'usuario_id',
        'es_lider',
        'es_activo',
    ];


    protected function casts(): array
    {
        return [
            'es_lider' => 'boolean',
            'es_activo' => 'boolean',
        ];
    }

    public function equipoSoporte(): BelongsTo
    {
        return $this->belongsTo(EquipoSoporte::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }
}
