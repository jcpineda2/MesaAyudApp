<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'codigo',
        'organizacion_id',
        'sede_id',
        'departamento_id',
        'solicitante_persona_id',
        'creado_por_usuario_id',
        'tipo_id',
        'categoria_id',
        'estado_id',
        'prioridad_id',
        'impacto_id',
        'urgencia_id',
        'asunto',
        'descripcion',
        'fecha_apertura',
        'fecha_primera_respuesta',
        'fecha_resolucion',
        'fecha_cierre',
        'fecha_cancelacion',
        'es_reabierto',
        'cantidad_reaperturas',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_primera_respuesta' => 'datetime',
            'fecha_resolucion' => 'datetime',
            'fecha_cierre' => 'datetime',
            'fecha_cancelacion' => 'datetime',
            'es_reabierto' => 'boolean',
            'cantidad_reaperturas' => 'integer',
        ];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'solicitante_persona_id');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'creado_por_usuario_id');
    }


    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TicketTipo::class, 'tipo_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(TicketCategoria::class, 'categoria_id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(TicketEstado::class, 'estado_id');
    }

    public function prioridad(): BelongsTo
    {
        return $this->belongsTo(TicketPrioridad::class, 'prioridad_id');
    }

    public function impacto(): BelongsTo
    {
        return $this->belongsTo(TicketImpacto::class, 'impacto_id');
    }

    public function urgencia(): BelongsTo
    {
        return $this->belongsTo(TicketUrgencia::class, 'urgencia_id');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(TicketAsignacion::class);
    }

    public function asignacionActual(): HasMany
    {
        return $this->hasMany(TicketAsignacion::class)
            ->where('es_asignacion_actual', true);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(TicketComentario::class);
    }


    public function archivos(): BelongsToMany
    {
        return $this->belongsToMany(
            Archivo::class,
            'ticket_archivos',
            'ticket_id',
            'archivo_id'
        )->withTimestamps();
    }

    public function historialEstados(): HasMany
    {
        return $this->hasMany(TicketEstadoHistorial::class);
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(TicketEvento::class);
    }
}
