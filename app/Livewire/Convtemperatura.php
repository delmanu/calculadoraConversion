<?php

namespace App\Livewire;

use Livewire\Component;

class Convtemperatura extends Component
{
    public $temperatura = 0;
    public $resultado = 0;

    public function render()
    {
        return view('livewire.convtemperatura');
    }

    public function convertir()
    {
        $this->resultado = ($this->temperatura - 32) * (5/9);
    }
}
