<?php

use App\Livewire\Admin\TicketTipos\Index  as TicketTipoIndex;
use App\Livewire\Admin\TicketEstados\Index  as TicketEstadoIndex;
use App\Livewire\Admin\TicketPrioridades\Index as TicketPrioridadIndex;
use App\Livewire\Admin\TicketImpactos\Index as TicketImpactoIndex;
use App\Livewire\Admin\TicketUrgencias\Index as TicketUrgenciaIndex;
use App\Livewire\Admin\TiposComentario\Index as TipoComentarioIndex;
use App\Livewire\Admin\TiposEventoTicket\Index as TipoEventoTicketIndex;
use App\Livewire\Admin\Organizaciones\Index as OrganizacionIndex;
use App\Livewire\Admin\Sedes\Index as SedeIndex;
use App\Livewire\Admin\Departamentos\Index as DepartamentoIndex;
use App\Livewire\Admin\Cargos\Index as CargoIndex;
use App\Livewire\Admin\Personas\Index as PersonaIndex;
use App\Livewire\Admin\UsuarioRoles\Index as UsuarioRolIndex;
use App\Livewire\Admin\EquiposSoporte\Index as EquipoSoporteIndex;
use App\Livewire\Admin\EquipoUsuarios\Index as EquipoUsuarioIndex;
use App\Livewire\Admin\TicketCategorias\Index as TicketCategoriaIndex;
use App\Livewire\Admin\Tickets\Index as TicketIndex;
use App\Livewire\Admin\Tickets\Show as TicketShow;
use App\Livewire\Admin\Usuarios\Index as UsuarioIndex;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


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

    Route::get('/admin/usuarios', UsuarioIndex::class)
        ->name('admin.usuarios.index');
    Route::get('/admin/ticket-tipos', TicketTipoIndex::class)
        ->name('admin.ticket-tipos.index');
    Route::get('/admin/ticket-estados', TicketEstadoIndex::class)
        ->name('admin.ticket-estados.index');
    Route::get('/admin/ticket-prioridades', TicketPrioridadIndex::class)
        ->name('admin.ticket-prioridades.index');
    Route::get('/admin/ticket-impactos', TicketImpactoIndex::class)
        ->name('admin.ticket-impactos.index');
    Route::get('/admin/ticket-urgencias', TicketUrgenciaIndex::class)
        ->name('admin.ticket-urgencias.index');
    Route::get('/admin/tipos-comentario', TipoComentarioIndex::class)
        ->name('admin.tipos-comentario.index');
    Route::get('/admin/tipos-evento-ticket', TipoEventoTicketIndex::class)
        ->name('admin.tipos-evento-ticket.index');
    Route::get('/admin/organizaciones', OrganizacionIndex::class)
        ->name('admin.organizaciones.index');
    Route::get('/admin/sedes', SedeIndex::class)
        ->name('admin.sedes.index');
    Route::get('/admin/departamentos', DepartamentoIndex::class)
        ->name('admin.departamentos.index');
    Route::get('/admin/cargos', CargoIndex::class)
        ->name('admin.cargos.index');
    Route::get('/admin/personas', PersonaIndex::class)
        ->name('admin.personas.index');

    Route::get('/admin/usuario-roles', UsuarioRolIndex::class)
        ->name('admin.usuario-roles.index');

    Route::get('/admin/equipos-soporte', EquipoSoporteIndex::class)
        ->name('admin.equipos-soporte.index');
    Route::get('/admin/equipo-usuarios', EquipoUsuarioIndex::class)
        ->name('admin.equipo-usuarios.index');

    Route::get('/admin/ticket-categorias', TicketCategoriaIndex::class)
        ->name('admin.ticket-categorias.index');

    Route::get('/admin/tickets', TicketIndex::class)
        ->name('admin.tickets.index');

    Route::get('/admin/tickets/{ticket}', TicketShow::class)
        ->name('admin.tickets.show');
});
