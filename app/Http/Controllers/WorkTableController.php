<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Image;

class WorkTableController extends Controller
{
    //


    public function __construct() {

        $this->middleware('auth');
    }

    public function index() {
        $user = Auth::user();
        $images = $user->images()->orderBy('id', 'desc')->get(); // Get all images that belong to the logged-in user in descending order by ID
        return view('work_table', compact('images')); 
    }
    
}
