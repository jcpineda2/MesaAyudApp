<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'persona_id',
        'nombre_usuario',
        'email',
        'password',
        'es_activo',
        'ultimo_acceso'
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ultimo_acceso' => 'datetime',
            'password' => 'hashed',
            'es_activo' => 'boolean',
        ];
    }

    public function puede(string $permiso): bool
    {
        [$modulo, $accion] = explode('.', $permiso);

        return $this->tienePermiso($modulo, $accion);
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Rol::class,
            'usuario_rol',
            'usuario_id',
            'rol_id'
        )
            ->withTimestamps();
    }

    public function archivosSubidos(): HasMany
    {
        return $this->hasMany(Archivo::class, 'subido_por_usuario_id');
    }

    public function cambiosEstadoTicket(): HasMany
    {
        return $this->hasMany(
            TicketEstadoHistorial::class,
            'cambiado_por_usuario_id'
        );
    }

    public function eventosTicket(): HasMany
    {
        return $this->hasMany(TicketEvento::class);
    }

    public function tieneRol(string $nombreRol): bool
    {
        return $this->roles()
            ->where('nombre_rol', $nombreRol)
            ->where('es_activo', true)
            ->exists();
    }

    public function esSuperAdministrador(): bool
    {
        return $this->tieneRol('Super Administrador');
    }

    public function tienePermiso(string $modulo, string $accion): bool
    {
        if (! $this->es_activo) {
            return false;
        }

        if ($this->esSuperAdministrador()) {
            return true;
        }

        return $this->roles()
            ->where('roles.es_activo', true)
            ->whereHas('permisos', function ($query) use ($modulo, $accion) {
                $query
                    ->where('permisos.modulo', $modulo)
                    ->where('permisos.accion', $accion)
                    ->where('permisos.es_activo', true);
            })
            ->exists();
    }
}
