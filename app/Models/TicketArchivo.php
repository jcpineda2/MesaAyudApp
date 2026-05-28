<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketArchivo extends Model
{
    protected $table = 'ticket_archivos';

    protected $fillable = [
        'ticket_id',
        'archivo_id',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function archivo(): BelongsTo
    {
        return $this->belongsTo(Archivo::class);
    }
}
