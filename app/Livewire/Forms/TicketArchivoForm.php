<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class TicketArchivoForm extends Form
{
    public $archivo = null;

    public function rules(): array
    {
        return [
            'archivo' => [
                'required',
                'file',
                'max:10240',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'archivo' => 'archivo',
        ];
    }

    public function resetear(): void
    {
        $this->reset();

        $this->archivo = null;
    }
}
