<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    //
   public function index()
   {
       //
       $pageTitle = "Home";
       return view('about_us');
   }

}
