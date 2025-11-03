<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Image;
use Livewire\WithFileUploads;


class CreateWork extends Component
{

    use WithFileUploads;

    public $sets = [
        ['customer_name' => '', 'address_street' => '','city_state_zip' => '','proposal_date' => '','job_title' => '', 'images_1'  => null, 'image_2' => null],
    ];

    public function mount()
    {
        $this->sets[] = ['customer_name' => '', 'address_street' => '','city_state_zip' => '','proposal_date' => '','job_title'=>'' , 'images_1'  => ''];
    }

    public function addSet()
    {
        $this->sets[] = ['customer_name' => '', 'address_street' => '','city_state_zip' => '','proposal_date' => '','job_title'=> '', 'images_1'  => ''];
    }

    public function removeSet($index)
    {
        unset($this->sets[$index]);
        $this->sets = array_values($this->sets);
    }

    public function copyCustomer_name($index)
    {
        if ($index > 0) {
            $this->sets[$index]['customer_name'] = $this->sets[$index - 1]['customer_name'];
            $this->sets[$index]['address_street'] = $this->sets[$index - 1]['address_street'];
            $this->sets[$index]['city_state_zip'] = $this->sets[$index - 1]['city_state_zip'];
            $this->sets[$index]['proposal_date'] = $this->sets[$index - 1]['proposal_date'];
            $this->sets[$index]['job_title'] = $this->sets[$index - 1]['job_title'];
        }
    }

 

    public function submit()
    {
        $this->validate([
            'sets.*.image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_6' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_7' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.image_8' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sets.*.customer_name' => 'required|string|max:255',
            'sets.*.address_street' => 'required|string|max:255',
            'sets.*.city_state_zip' => 'required|string|max:255',
            'sets.*.proposal_date' => 'required|date',
            'sets.*.job_title' => 'required|string|max:255',
            'sets.*.job_description' => 'required|string',
            'sets.*.job_correction' => 'nullable|string',
            'sets.*.estimate' => 'required|numeric|min:0',
            'sets.*.total_cost' => 'required|numeric|min:0',
        ]);
    
        foreach ($this->sets as $set) {
            $data = [
                'customer_name' => $set['customer_name'],
                'address_street' => $set['address_street'],
                'city_state_zip' => $set['city_state_zip'],
                'proposal_date' => $set['proposal_date'],
                'job_title' => $set['job_title'],
                'job_description' => $set['job_description'],
                'job_correction' => $set['job_correction'] ?? null,
                'estimate' => $set['estimate'],
                'total_cost' => $set['total_cost'],
                'user_id' => Auth::id(),
                'file_number' => $this->generateFileNumber(),
            ];
    
            // Ensure each image is uploaded properly
            for ($i = 1; $i <= 8; $i++) {
                $imageKey = "image_{$i}";
    
                if (isset($set[$imageKey]) && $set[$imageKey] && $set[$imageKey]->isValid()) {
                    try {
                        $path = $set[$imageKey]->store('public/images');
                        $data[$imageKey] = basename($path); 
                    } catch (\Exception $e) {
                        \Log::error("Failed to upload {$imageKey}: " . $e->getMessage());
                        session()->flash('error', "Error uploading {$imageKey}. Try again.");
                        return;
                    }
                }
            }
    
            // Store data in DB
            Image::create($data);
        }
    
        session()->flash('success', 'Images uploaded successfully!');
        // $this->reset(); // Reset form after successful submission
        // session()->flash('success', 'File and descriptions uploaded successfully');
        return redirect()->route('table')->with('message');
    }
 

    public function generateFileNumber()
    {
        $year = date('Y');
        // $sixDigits = mt_rand(1000, 9999);
        $twoDigits = mt_rand(10, 99);

        return $year  . $twoDigits;
    }

    public function render()
    {
        return view('livewire.create-work');
    }





}
