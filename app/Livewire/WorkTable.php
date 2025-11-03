<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Image;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;  
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class WorkTable extends Component
{
    public $images;
    public $temporaryLink;


    // Original mount method (modifying to handle payment_received)
    public function mount()
    {
        // Fetch images for the authenticated user
        $this->images = Image::where('user_id', Auth::id())->orderBy('id', 'desc')->get();

        // Add temporary link and payment_received to each image
        foreach ($this->images as $image) {
            $image->temporary_link = $this->generateTemporaryLink($image->id);
            $image->payment_received = $image->payment_received ?? 0; // Default to 0 if not set
            $image->job_complete = $image->job_complete ?? 0; // Default to 0 if not set
        }
    }


    //Signature link by ID will last for 600minutes
    public function generateTemporaryLink($id)
    {
        return URL::temporarySignedRoute(
            'sign', now()->addMinutes(600), ['id' => $id]
        );
    }

    public function updateImage()
    {
        $this->validate([
            'images.customer_name' => 'required|string|max:255',
            'images.file_name' => 'nullable|string',
        ]);

        $this->image->save();

        session()->flash('message', 'Image updated successfully.');
    }

    //Update paymentReceive when checked
    public function updatePaymentReceived($imageId, $value)
        {
            // Find the image
            $image = Image::find($imageId);

            if ($image) {
                // Update the payment_received status
                $image->payment_received = $value;
                $image->job_complete = $value;

                if ($image->payment_received == 1) {
                    // If payment is received, create a new Transaction entry
                    Transaction::create([
                        'image_id' => $image->id,  // The ID of the image
                        'amount' => $image->total_cost, // The total cost of the image
                        'account_id' => 1,
                        'comment' => 'PJ'.$image->file_number.' Complete',
                        'file_number' => $image->file_number, // The file number of the image
                        'user_id' => Auth::id() // The current user's ID

                    ]);
                } elseif ($image->payment_received == 0) {
                    // If payment is not received (unchecked), delete the associated transaction
                    Transaction::where('image_id', $image->id)->delete();
                }

                // Save the changes to the image, which will automatically update the updated_at timestamp
                $image->save();

                // Optionally update the local images collection to reflect changes immediately
                $this->images = $this->images->map(function($img) use ($imageId, $value) {
                    if ($img->id == $imageId) {
                        $img->payment_received = $value;
                    }
                    return $img;
                });
            }
        }

    public function updateCompleteStatus($imageId, $value)
        {
            // Find the image
            $image = Image::find($imageId);

            if ($image) {
                // Update the payment_received status
                $image->job_complete = $value;
            }
            else {
                $image->job_complete = null;
            }
                // Save the changes to the image, which will automatically update the updated_at timestamp
                $image->save();
        }
        


    public function render()
    {
        return view('livewire.work-table' )->layout('layouts.LivewireApp');
    }
}
