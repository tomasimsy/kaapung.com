<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Image;

class FileNumberController extends Controller
{
    //


    public function __construct() {

        $this->middleware('auth');
    }

    public function index() {
        $user = Auth::user();
        $fileNumbers = $user->images()->orderBy('id', 'desc')->get(); // Get all images that belong to the logged-in user in descending order by ID
        return view('file_number', compact('fileNumbers')); 
    }

    public function file_number($fileNumber)
    {
        
            $fileNumbers = Image::where('file_number', $fileNumber)->get();
    
            if ($fileNumbers->isEmpty()) {
                return redirect()->route('work-table')->with('error', 'No records found for this file number.');
            }
    
            return view('file_number', compact('fileNumbers'));
        
    }

    // public function update(Request $request, $id)
    // {
    //     $image = Image::find($id);
    //     $image->{$request->field} = $request->value;
    //     $image->save();

    //     return response()->json(['success' => true]);
    // }
    
}
