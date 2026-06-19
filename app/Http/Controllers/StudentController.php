<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial; 
use App\Models\Project; // IMPORT THE PROJECT MODEL!

class StudentController extends Controller
{
    public function index()
    {
        // Fetch the testimonials
        $testimonials = Testimonial::all(); 
        
        // <-- 2. ADD THIS LINE: Fetch the first 4 projects for the preview gallery
        $projects = Project::take(4)->get(); 
        
        // <-- 3. UPDATE THIS LINE: Add 'projects' inside the compact() function
        return view('students&alumni', compact('testimonials', 'projects')); 
    }

    public function projects()
    {
        // Fetch all projects (we can later paginate this if we get too many!)
        $projects = Project::all();
        
        return view('projects', compact('projects'));
    }
}