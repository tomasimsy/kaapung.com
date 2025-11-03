<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class PdfController extends Controller
{

    //For customer View PDF
    public function generatePDF($file_number)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Enable remote file access
        $dompdf = new Dompdf($options);
    
        // Fetch images by file_number from the Image table
        $images = Image::where('file_number', $file_number)->get();
    
        // Fetch signatures by file_number from the Signature table
        $signatures = Image::where('file_number', $file_number)
                            ->whereNotNull('signature_path')
                            ->get();
    
        // Prepare data for the view
        $data = $images->map(function ($image, $index) use ($signatures) {
            $signature = $signatures->firstWhere(function ($sig) use ($image) {
                return $sig->file_number === $image->file_number;
            });
            return (object) [
                'title' => 'Page ' . ($index + 1),
                'customer_name' => $image->customer_name,
                'image_1' => $this->getBase64Image($image->image_1),
                'image_2' => $this->getBase64Image($image->image_2),
                'image_3' => $this->getBase64Image($image->image_3),
                'image_4' => $this->getBase64Image($image->image_4),
                'image_5' => $this->getBase64Image($image->image_5),
                'image_6' => $this->getBase64Image($image->image_6),
                'image_7' => $this->getBase64Image($image->image_7),
                'image_8' => $this->getBase64Image($image->image_8),
                'job_description' => $image->job_description,
                'job_correction' => $image->job_correction,
                'address_street' => $image->address_street,
                'city_state_zip' => $image->city_state_zip,
                'proposal_date' => $image->proposal_date,
                'job_title' => $image->job_title,
                'estimate' => $image->estimate,
                'total_cost' => $image->total_cost,
                'signature_date' => $image->signature_date,
                'id' => $image->id,
                'file_number' => $image->file_number,
                'signature_path' => $signature ? $signature->signature_path : null,
            
            ];
            if ($images->isEmpty() && $signatures->isEmpty()) {
                abort(404, 'File not found');
            }
        
        });
    
             // Load the view and pass the data
            $html = View::make('pdf/pdf_view', ['data' => $data])->render();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            return $dompdf->stream('OneSquareRoof_PDF.pdf', ['Attachment' => false]);
        // return view('pdf/pdf_view', ['data' => $data]);
    }

      //For customer sign PDF
      public function viewPDF($file_number)
      {
          // Fetch images by file_number from the Image table
          $images = Image::where('file_number', $file_number)->get();
  
          // Fetch signatures by file_number from the Signature table
          $signatures = Image::where('file_number', $file_number)
                              ->whereNotNull('signature_path')
                              ->get();
  
           // Prepare data for the view
          $data = $images->map(function ($image, $index) use ($signatures) {
          $signature = $signatures->firstWhere(function ($sig) use ($image) {
                  return $sig->file_number === $image->file_number;
                      });
  
          return (object) [
              'title' => 'Page ' . ($index + 1),
              'customer_name' => $image->customer_name,
              'image_1' => $this->getBase64Image($image->image_1),
              'image_2' => $this->getBase64Image($image->image_2),
              'image_3' => $this->getBase64Image($image->image_3),
              'image_4' => $this->getBase64Image($image->image_4),
              'image_5' => $this->getBase64Image($image->image_5),
              'image_6' => $this->getBase64Image($image->image_6),
              'image_7' => $this->getBase64Image($image->image_7),
              'image_8' => $this->getBase64Image($image->image_8),
              'job_description' => $image->job_description,
              'job_correction' => $image->job_correction,
              'address_street' => $image->address_street,
              'city_state_zip' => $image->city_state_zip,
              'proposal_date' => $image->proposal_date,
              'job_title' => $image->job_title,
              'estimate' => $image->estimate,
              'total' => $image->total_cost,
              'signature_date' => $image->signature_date,
              'id' => $image->id,
              'file_number' => $image->file_number, // Include file_number
              'signature_path' => $signature ? $signature->signature_path : null,
          ];
          if ($images->isEmpty() && $signatures->isEmpty()) {
            abort(404, 'File not found');
        }
    
          });
      
          // Return the view and pass the data
          return view('pdf/pdf_customer_sign', ['data' => $data]);
      }

    

    private function getBase64Image($imagePath)
    {
        $path = storage_path('app/public/images/' . $imagePath);
        if (is_file($path)) {
            $imageData = base64_encode(file_get_contents($path));
            return 'data:image/jpeg;base64,' . $imageData;
        }
        return null;
    }

  
    

    
    //Sasve signature for the same file number
    public function saveSignature(Request $request, $id)
        {
            $image = Image::findOrFail($id);
            $fileNumber = $image->file_number;
            $signatureData = $request->input('signature');

            if (is_null($signatureData)) {
                return redirect()->back()->with('error', 'Signature data is missing.');
            }

            $randomName = Str::random(10);
            $signaturePath = 'signatures/' . $randomName . '.png'; // Relative path within public directory

            $imageData = explode(',', $signatureData)[1];
            $imageData = base64_decode($imageData);
            Storage::disk('public')->put($signaturePath, $imageData); // Save to public disk

            // Update all image records with the same file number
            Image::where('file_number', $fileNumber)
                ->update(['signature_path' => $signaturePath, 'signature_date' => now()->format('Y-m-d')]);

            return redirect()->route('home')->with('message', 'Signature saved successfully.');
        }
 


}
