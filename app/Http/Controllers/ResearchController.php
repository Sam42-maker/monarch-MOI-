<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paper;

class ResearchController extends Controller
{
    // This function simply loads the page
    public function index()
    {
        $papers = Paper::all();
        return view('research', compact('papers')); 
    }

    public function submitPaper(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Paper::create($request->only(['name', 'author', 'description']));

        return redirect()->route('research')->with('success', 'Paper submitted successfully!');
    }
}