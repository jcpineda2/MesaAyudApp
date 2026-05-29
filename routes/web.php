<?php

use App\Livewire\Admin\TicketTipos\Index  as TicketTipoIndex;
use App\Livewire\Admin\TicketEstados\Index  as TicketEstadoIndex;
use App\Livewire\Admin\TicketPrioridades\Index as TicketPrioridadIndex;
use App\Livewire\Admin\TicketImpactos\Index as TicketImpactoIndex;
use App\Livewire\Admin\TicketUrgencias\Index as TicketUrgenciaIndex;
use App\Livewire\Admin\TiposComentario\Index as TipoComentarioIndex;
use App\Livewire\Admin\TiposEventoTicket\Index as TipoEventoTicketIndex;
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
//});
