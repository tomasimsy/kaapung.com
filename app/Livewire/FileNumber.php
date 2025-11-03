<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;



class FileNumber extends Component
{
   
    public $file_number;
    public $images;

    public function mount($file_number)
    {
       

        $this->file_number = $file_number;
        $this->images = Image::where('file_number', $file_number)->get();

        //Abort if no file_number foun
        if ($this->images->isEmpty()) {
            abort(404, 'File not found');
        }
    }

    public function updateImage($imageId, $field, $value)
    {
        $image = Image::find($imageId);
        // Check if the new value is different from the existing value
        if ($image->$field !== $value) 
        {
            $image->$field = $value;
            $image->save();
        }
    }

    public function render()
    {
        return view('livewire.file-number')->layout('layouts.app');
    }

}
