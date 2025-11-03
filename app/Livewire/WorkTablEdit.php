<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class WorkTableEdit extends Component
{
    public $image;

    public function mount($id)
    {
        $this->image = Image::findOrFail($id);
    }

    public function updateImage()
    {
        $this->image->save();

        session()->flash('message', 'Image updated successfully.');
    }

    // public function render()
    // {
    //     return view('livewire.images-editor');
    // }

}
