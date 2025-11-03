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
    public $images;
    public $signaturePath;

    public function mount($id)
    {
        $this->images = Image::findOrFail($id);
        $this->signaturePath = $this->images->getSignatureImagePath(); // Correct method call

    }

    
    public function render()
    {
        return view('livewire.images-editor', [
            'images' => $this->images,
        ])->layout('layouts.show');
    }
}
