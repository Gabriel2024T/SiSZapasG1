<?php

namespace App\Livewire;

use App\Support\StoreContactConfig;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ContactConfigMain extends Component
{
    public string $whatsapp_numero = '';

    public string $whatsapp_visible = '';

    public string $correo = '';

    public string $horario = '';

    public string $ubicacion_titulo = '';

    public string $ubicacion_detalle = '';

    public string $ciudad_footer = '';

    public string $lema_footer = '';

    public function mount(): void
    {
        $datos = StoreContactConfig::obtener();

        $this->whatsapp_numero = $datos['whatsapp_numero'];
        $this->whatsapp_visible = $datos['whatsapp_visible'];
        $this->correo = $datos['correo'];
        $this->horario = $datos['horario'];
        $this->ubicacion_titulo = $datos['ubicacion_titulo'];
        $this->ubicacion_detalle = $datos['ubicacion_detalle'];
        $this->ciudad_footer = $datos['ciudad_footer'];
        $this->lema_footer = $datos['lema_footer'];
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        return [
            'whatsapp_numero' => 'required|string|min:9|max:20',
            'whatsapp_visible' => 'required|string|max:30',
            'correo' => 'required|email|max:120',
            'horario' => 'required|string|max:160',
            'ubicacion_titulo' => 'required|string|max:100',
            'ubicacion_detalle' => 'required|string|max:200',
            'ciudad_footer' => 'required|string|max:80',
            'lema_footer' => 'required|string|max:160',
        ];
    }

    public function save(): void
    {
        $datos = $this->validate();

        StoreContactConfig::guardar(array_map('trim', $datos));

        session()->flash('mensaje', 'Información de contacto actualizada.');
    }

    public function render(): View
    {
        return view('livewire.contact-config-main');
    }
}
