<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    public function index()
    {
        return view('create');
    }

    public function create()
    {
        return view('upload');
    }

    private function generateFileNumber()
    {
        $year = date('Y'); // Get the full current year

        // Retrieve the latest file number from the database for the current year
        $latestFileNumber = Image::whereYear('created_at', date('Y'))
            ->orderBy('file_number', 'desc')
            ->value('file_number');

        // Extract the number part and increment it
        $latestNumber = $latestFileNumber ? (int)substr($latestFileNumber, 4) : 0;
        $newNumber = str_pad($latestNumber + 1, 3, '0', STR_PAD_LEFT);

        return $year . $newNumber; // Combine the year and new number to create the file number
    }

    public function store(Request $request)
    {
        $messages = [
            'images.*.max' => 'The image size must not exceed 2MB.',
        ];
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'descriptions.*' => 'string|nullable',
            'estimate' => 'required|numeric',
            'total_cost' => 'required|numeric',
        ]);

        $data = [];
        for ($i = 0; $i < 10; $i++) {
            if ($request->hasFile('images.' . $i) && $request->file('images.' . $i)->isValid()) {
                $path = $request->file('images.' . $i)->store('public/images');
                $data["image_" . ($i + 1)] = basename($path);
            }
        }

        $data['customer_name'] = $request->customer_name;
        $data['address_street'] = $request->address_street;
        $data['city_state_zip'] = $request->city_state_zip;
        $data['proposal_date'] = $request->proposal_date;
        $data['job_title'] = $request->job_title;
        $data['job_description'] = $request->job_description;
        $data['job_correction'] = $request->job_correction;
        $data['estimate'] = $request->estimate;
        $data['total_cost'] = $request->total_cost;
        $data['user_id'] = Auth::id();
        $data['file_number'] = $this->generateFileNumber();

        $images = Image::create($data);

        return redirect()->route('show', ['id' => $images->id])->with('success', 'Images and descriptions uploaded successfully');
    }
    

    public function edit($id)
    {
        

        $images = Image::findOrFail($id);
        return view('edit', compact('images'));
    }

    public function update(Request $request, $id)
    {
        // Validate the request
        $validatedData = $request->validate([
            'customer_name' => 'required|string',
            'address_street' => 'required|string',
            'city_state_zip' => 'required|string',
            'proposal_date' => 'required|date',
            'job_title' => 'required|string',
            'job_description' => 'nullable|string',
            'job_correction' => 'nullable|string',
            'estimate' => 'required|numeric',
            'total_cost' => 'required|numeric',
    
            // Image validation (no 'sets' prefix)
            'image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_6' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_7' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_8' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    
        // Fetch the existing record
        $imageRecord = Image::findOrFail($id);
    
        // Prepare the data to be updated
        $data = [
            'customer_name' => $request->customer_name,
            'address_street' => $request->address_street,
            'city_state_zip' => $request->city_state_zip,
            'proposal_date' => $request->proposal_date,
            'job_title' => $request->job_title,
            'job_description' => $request->job_description,
            'job_correction' => $request->job_correction,
            'estimate' => $request->estimate,
            'total_cost' => $request->total_cost,
        ];
    
        // Handle image uploads
        for ($i = 1; $i <= 8; $i++) {
            $imageKey = "image_{$i}";
    
            if ($request->hasFile($imageKey) && $request->file($imageKey)->isValid()) {
                // Delete old image if exists
                if ($imageRecord->$imageKey) {
                    Storage::delete('public/images/' . $imageRecord->$imageKey);
                }
    
                // Store new image
                try {
                    $path = $request->file($imageKey)->store('public/images');
                    $data[$imageKey] = basename($path);
                } catch (\Exception $e) {
                    \Log::error("Failed to upload {$imageKey}: " . $e->getMessage());
                    return back()->with('error', "Error uploading {$imageKey}. Try again.");
                }
            }
        }
    
        // Update the existing record
        $updated = $imageRecord->update($data);
    
        if (!$updated) {
            \Log::error("Failed to update record ID: {$id}");
            return back()->with('error', 'Failed to update record.');
        }
    
        return redirect()->route('table')->with('success', 'Record updated successfully');
    }

    public function show($id)
    {
        $images = Image::findOrFail($id);
        if ($images->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $signaturePath = $images->getSignatureImagePath(); // Correct method call

        return view('show', compact('images', 'signaturePath'));
    }

 

    public function updateTemp(Request $request, $id)
    {
        $images = Image::findOrFail($id);
    
        $signatureData = $request->input('signature');
        if (is_null($signatureData)) {
            return redirect()->back()->with('error', 'Signature data is missing.');
        }
    
        // Generate a random name for the signature file
        $randomName = Str::random(10);
        $signaturePath = 'public/signatures/' . $randomName . '.png';
    
        // Convert the signature data to an image file
        $imageData = explode(',', $signatureData)[1];
        $imageData = base64_decode($imageData);
        Storage::put($signaturePath, $imageData);
    
        // Update the image record with the signature path
        $images->signature_path = $signaturePath;
        $images->signature_date = now()->format('Y-m-d'); // Save the current date
        $success = $images->save();
    
        // Check if the image was saved successfully
        if ($success) {
            return redirect()->route('home')->with('message', 'Image updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update the image.');
        }
    }

    
    public function destroy($id)
    {
        $image = Image::findOrFail($id);
        $image->delete();

        return redirect()->route('table')->with('success', 'File deleted successfully');
    }

    public function restore($id)
    {
        $image = Image::withTrashed()->findOrFail($id);
        $image->restore();

        return redirect()->route('show')->with('success', 'File restored successfully');
    }

    public function forceDelete($id)
    {
        $image = Image::withTrashed()->findOrFail($id);
        $image->forceDelete();

        return redirect()->route('show')->with('success', 'File permanently deleted');
    }

 


}
