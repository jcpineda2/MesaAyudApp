<?php

use App\Livewire\Admin\Cargos\Index as CargoIndex;
use App\Livewire\Admin\Departamentos\Index as DepartamentoIndex;
use App\Livewire\Admin\EquipoUsuarios\Index as EquipoUsuarioIndex;
use App\Livewire\Admin\EquiposSoporte\Index as EquipoSoporteIndex;
use App\Livewire\Admin\Organizaciones\Index as OrganizacionIndex;
use App\Livewire\Admin\Personas\Index as PersonaIndex;
use App\Livewire\Admin\Sedes\Index as SedeIndex;
use App\Livewire\Admin\TicketCategorias\Index as TicketCategoriaIndex;
use App\Livewire\Admin\TicketEstados\Index as TicketEstadoIndex;
use App\Livewire\Admin\TicketImpactos\Index as TicketImpactoIndex;
use App\Livewire\Admin\TicketPrioridades\Index as TicketPrioridadIndex;
use App\Livewire\Admin\Tickets\Index as TicketIndex;
use App\Livewire\Admin\Tickets\Show as TicketShow;
use App\Livewire\Admin\TicketTipos\Index as TicketTipoIndex;
use App\Livewire\Admin\TicketUrgencias\Index as TicketUrgenciaIndex;
use App\Livewire\Admin\TiposComentario\Index as TipoComentarioIndex;
use App\Livewire\Admin\TiposEventoTicket\Index as TipoEventoTicketIndex;
use App\Livewire\Admin\UsuarioRoles\Index as UsuarioRolIndex;
use App\Livewire\Admin\Usuarios\Index as UsuarioIndex;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.tickets.index')
        : redirect()->route('login');
});

Route::get('/login', Login::class)
    ->middleware('guest')
    ->name('login');

Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/tickets', TicketIndex::class)
        ->middleware('permiso:tickets,ver')
        ->name('admin.tickets.index');

    Route::get('/admin/tickets/{ticket}', TicketShow::class)
        ->middleware('permiso:tickets,ver')
        ->name('admin.tickets.show');

    Route::get('/admin/usuarios', UsuarioIndex::class)
        ->middleware('permiso:usuarios,ver')
        ->name('admin.usuarios.index');

    Route::get('/admin/usuario-roles', UsuarioRolIndex::class)
        ->middleware('permiso:usuarios,asignar_roles')
        ->name('admin.usuario-roles.index');

    Route::get('/admin/personas', PersonaIndex::class)
        ->middleware('permiso:personas,ver')
        ->name('admin.personas.index');

    Route::get('/admin/equipos-soporte', EquipoSoporteIndex::class)
        ->middleware('permiso:equipos_soporte,ver')
        ->name('admin.equipos-soporte.index');

    Route::get('/admin/equipo-usuarios', EquipoUsuarioIndex::class)
        ->middleware('permiso:equipos_soporte,asignar_usuarios')
        ->name('admin.equipo-usuarios.index');

    Route::get('/admin/organizaciones', OrganizacionIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.organizaciones.index');

    Route::get('/admin/sedes', SedeIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.sedes.index');

    Route::get('/admin/departamentos', DepartamentoIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.departamentos.index');

    Route::get('/admin/cargos', CargoIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.cargos.index');

    Route::get('/admin/ticket-categorias', TicketCategoriaIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-categorias.index');

    Route::get('/admin/ticket-tipos', TicketTipoIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-tipos.index');

    Route::get('/admin/ticket-estados', TicketEstadoIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-estados.index');

    Route::get('/admin/ticket-prioridades', TicketPrioridadIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-prioridades.index');

    Route::get('/admin/ticket-impactos', TicketImpactoIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-impactos.index');

    Route::get('/admin/ticket-urgencias', TicketUrgenciaIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.ticket-urgencias.index');

    Route::get('/admin/tipos-comentario', TipoComentarioIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.tipos-comentario.index');

    Route::get('/admin/tipos-evento-ticket', TipoEventoTicketIndex::class)
        ->middleware('permiso:catalogos,ver')
        ->name('admin.tipos-evento-ticket.index');
});
