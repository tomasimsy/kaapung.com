<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $images;
    public $customer_name;
    public $address_street;
    public $city_state_zip;
    public $proposal_date;
    public $job_title;
    public $job_description;
    public $job_correction;
    public $estimate;
    public $total_cost;
    public $newImages = []; // Array to store new uploaded images

    public function mount($id)
    {
        $this->images = Image::findOrFail($id);
        $this->customer_name = $this->images->customer_name;
        $this->address_street = $this->images->address_street;
        $this->city_state_zip = $this->images->city_state_zip;
        $this->proposal_date = $this->images->proposal_date;
        $this->job_title = $this->images->job_title;
        $this->job_description = $this->images->job_description;
        $this->job_correction = $this->images->job_correction;
        $this->estimate = $this->images->estimate;
        $this->total_cost = $this->images->total_cost;
    }

    // public function update(Request $request, $id)
    // {
    //     dd($request->all(), $request->file());
    //     // Validate the request
    //     $validatedData = $request->validate([
    //         'customer_name' => 'required|string',
    //         'address_street' => 'required|string',
    //         'city_state_zip' => 'required|string',
    //         'proposal_date' => 'required|date',
    //         'job_title' => 'required|string',
    //         'job_description' => 'nullable|string',
    //         'job_correction' => 'nullable|string',
    //         'estimate' => 'required|numeric',
    //         'total_cost' => 'required|numeric',
    
    //         // Image validation (no 'sets' prefix)
    //         'image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_6' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_7' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'image_8' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //     ]);
    
    //     // Fetch the existing record
    //     $imageRecord = Image::findOrFail($id);
    
    //     // Prepare the data to be updated
    //     $data = [
    //         'customer_name' => $request->customer_name,
    //         'address_street' => $request->address_street,
    //         'city_state_zip' => $request->city_state_zip,
    //         'proposal_date' => $request->proposal_date,
    //         'job_title' => $request->job_title,
    //         'job_description' => $request->job_description,
    //         'job_correction' => $request->job_correction,
    //         'estimate' => $request->estimate,
    //         'total_cost' => $request->total_cost,
    //     ];
    
    //     // Handle image uploads
    //     for ($i = 1; $i <= 8; $i++) {
    //         $imageKey = "image_{$i}";
    
    //         if ($request->hasFile($imageKey) && $request->file($imageKey)->isValid()) {
    //             // Delete old image if exists
    //             if ($imageRecord->$imageKey) {
    //                 Storage::delete('public/images/' . $imageRecord->$imageKey);
    //             }
    
    //             // Store new image
    //             try {
    //                 $path = $request->file($imageKey)->store('public/images');
    //                 $data[$imageKey] = basename($path);
    //             } catch (\Exception $e) {
    //                 \Log::error("Failed to upload {$imageKey}: " . $e->getMessage());
    //                 return back()->with('error', "Error uploading {$imageKey}. Try again.");
    //             }
    //         }
    //     }
    
    //     // Update the existing record
    //     $updated = $imageRecord->update($data);
    
    //     if (!$updated) {
    //         \Log::error("Failed to update record ID: {$id}");
    //         return back()->with('error', 'Failed to update record.');
    //     }
    
    //     return redirect()->route('table')->with('success', 'Record updated successfully');
    // }

    public function render()
    {
        return view('livewire.edit')->layout('layouts.app');
    }
}