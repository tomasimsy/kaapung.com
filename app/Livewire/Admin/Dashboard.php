<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Livewire\withPagination;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{

    #[computed()]
    public function Posts(){
        return Post::take(5)->get();
    }
    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
