<?php

namespace App\Livewire\Guest;

use App\Models\Post;
use Livewire\withPagination;
use Livewire\Attributes\Computed;
use Livewire\Component;

class GuestHome extends Component
{

    #[computed()]
    public function guests(){
        return Post::take(5)->get();
    }

    public function render()
    {
        return view('livewire.guest.guest-home');
    }
}
