<?php

namespace App\Livewire;

use Livewire\Component;

class Convdivisas extends Component
{
    public $monedamxn = 0;
    public $resultado = 0;

    public function render()
    {
        return view('livewire.convdivisas');
    }

    public function convertir()
    {
        $this->resultado = $this->monedamxn * 0.058;
    }
}
