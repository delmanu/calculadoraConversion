<?php

namespace App\Livewire;

use Livewire\Component;

class Convpeso extends Component
{
    public $libra = 0;
    public $resultado = 0;

    public function render()
    {
        return view('livewire.convpeso');
    }

    public function convertir()
    {
        $this->resultado = $this->libra * 0.454;
    }
}
