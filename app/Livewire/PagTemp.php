<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;

class PagTemp extends Component{
    #[Validate('required')]
    public $max='';
    #[Validate('required')]
    public $min='';
    #[Validate('required')]
    public $fecha='';
    public $arreglo=[];
    
    public function guardar(){
        $this->validate();

        $this->arreglo[] = [
            'maxima' => $this->max,
            'minima' => $this->min,
            'fecha'  => $this->fecha,
        ];

        $this->reset(['max', 'min', 'fecha']);
    }
    
    public function render()
    {
        return view('livewire.pag-temp');
    }
}
