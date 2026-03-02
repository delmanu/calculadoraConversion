<?php

namespace App\Livewire;

use Livewire\Component;

class Convliquidos extends Component
{
    public $galon = 0;
    public $resultado = 0;

    public function render()
    {
        return view('livewire.convliquidos');
    }

    public function convertir()
    {
        $this->resultado = $this->galon * 3.785;
    }
}
