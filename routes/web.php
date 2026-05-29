<?php

use App\Livewire\Admin\TicketTipos\Index  as TicketTipoIndex;
use App\Livewire\Admin\TicketEstados\Index  as TicketEstadoIndex;
use App\Livewire\Admin\TicketPrioridades\Index as TicketPrioridadIndex;
use App\Livewire\Admin\TicketImpactos\Index as TicketImpactoIndex;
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
//});
