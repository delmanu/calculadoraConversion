<?php

namespace App\Livewire;

use Livewire\Component;

class Convmedidas extends Component
{
    public $yarda = 0;
    public $resultado = 0;

    public function render()
    {
        return view('livewire.convmedidas');
    }

    public function convertir()
    {
        $this->resultado = $this->yarda * 0.914;
    }
}
