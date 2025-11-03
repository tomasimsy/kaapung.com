<?php

namespace App\Livewire\Pages\Location;

use Livewire\Component;

class CharlotteNeighborhoods extends Component
{

    public $city ="Charlotte";

    public function render()
    {
        return view('livewire.pages.location.charlotte-neighborhoods');
    }
}
