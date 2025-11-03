<?php

namespace App\Livewire\Pages\Clients;

use Livewire\Component;

class ClientsList extends Component
{

    public $city ="Charlotte";
    public function render()
    {
        return view('livewire.pages.clients.clients-list');
    }
}
