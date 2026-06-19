<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    // This function simply loads the page
    public function index()
    {
       
        return view('about&partners'); 
    }
}