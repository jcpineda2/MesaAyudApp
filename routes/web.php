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
use Illuminate\Support\Facades\Route;

//Route::middleware(['auth'])->group(function () {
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
//});
