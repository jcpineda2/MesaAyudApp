<?php

namespace App\Livewire\Forms;

use App\Models\Organizacion;
use Illuminate\Validation\Rule;
use Livewire\Form;

class OrganizacionForm extends Form
{
    public ?int $id = null;

    public string $nombre = '';

    public ?string $razon_social = null;

    public ?string $ruc = null;

    public ?string $email = null;

    public ?string $telefono = null;

    public ?string $sitio_web = null;

    public ?string $direccion = null;

    public bool $es_activa = true;

    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('organizaciones', 'nombre')->ignore($this->id),
            ],
            'razon_social' => [
                'nullable',
                'string',
                'max:180',
            ],
            'ruc' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('organizaciones', 'ruc')->ignore($this->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:50',
            ],
            'sitio_web' => [
                'nullable',
                'string',
                'max:180',
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'es_activa' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'nombre' => 'nombre',
            'razon_social' => 'razón social',
            'ruc' => 'RUC',
            'email' => 'correo electrónico',
            'telefono' => 'teléfono',
            'sitio_web' => 'sitio web',
            'direccion' => 'dirección',
            'es_activa' => 'estado',
        ];
    }

    public function setOrganizacion(Organizacion $organizacion): void
    {
        $this->id = $organizacion->id;
        $this->nombre = $organizacion->nombre;
        $this->razon_social = $organizacion->razon_social;
        $this->ruc = $organizacion->ruc;
        $this->email = $organizacion->email;
        $this->telefono = $organizacion->telefono;
        $this->sitio_web = $organizacion->sitio_web;
        $this->direccion = $organizacion->direccion;
        $this->es_activa = (bool) $organizacion->es_activa;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->nombre = '';
        $this->razon_social = null;
        $this->ruc = null;
        $this->email = null;
        $this->telefono = null;
        $this->sitio_web = null;
        $this->direccion = null;
        $this->es_activa = true;
    }
}
