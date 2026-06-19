<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Later, this data will come from your Database/Models!
        // For now, we simulate it to test the connection.
        $stats = [
            'students' => 100,
            'lecturers' => 25,
            'alumni' => 255,
            'partners' => 30
        ];

        // Pass the $stats array into your home.blade.php view
        return view('home', compact('stats'));
    }
}