<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class TicketComentarioForm extends Form
{
    public ?int $tipo_comentario_id = null;

    public string $comentario = '';

    public bool $es_interno = false;

    public function rules(): array
    {
        return [
            'tipo_comentario_id' => [
                'required',
                'integer',
                'exists:tipos_comentario,id',
            ],
            'comentario' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
            'es_interno' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'tipo_comentario_id' => 'tipo de comentario',
            'comentario' => 'comentario',
            'es_interno' => 'comentario interno',
        ];
    }

    public function resetear(): void
    {
        $this->reset();

        $this->tipo_comentario_id = null;
        $this->comentario = '';
        $this->es_interno = false;
    }
}
