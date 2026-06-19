<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Don't forget to import it at the top!
use App\Http\Controllers\StudentController; // Import the StudentController
use App\Http\Controllers\ContactController; // Import the ContactController 
use App\Http\Controllers\ResearchController; // Import the ResearchController
use App\Http\Controllers\AcademicController; // Import the AcademicController



// The Homepage (Using your new HomeController)
// Route the homepage to the HomeController's 'index' method
Route::get('/', [HomeController::class, 'index']);

// Your New Pages
Route::get('/students&alumni', [StudentController::class, 'index']);
Route::get('/ccontact', [ContactController::class, 'index']);
Route::get('/academic&downloads', [AcademicController::class, 'index']);

Route::get('/about&partners', [App\Http\Controllers\AboutController::class, 'index']);
Route::get('/projects', [App\Http\Controllers\StudentController::class, 'projects']);

Route::get('/research', [ResearchController::class, 'index']);
Route::post('/research/submit-paper', [ResearchController::class, 'submitPaper'])->name('research.submitPaper');

Route::get('/research-areas-groups', function () {
    return view('all'); // Diubah dari 'grants.all' menjadi 'all'
})->name('grants.all');

// Route baru untuk halaman detail jurnal
Route::get('/research/detail/{category}/{id}', function ($category, $id) {
    // Di sini nantinya kamu bisa mengambil data dari Database berdasarkan ID
    // Untuk sekarang kita lempar category dan id ke view
    return view('detail-journal', compact('category', 'id'));
})->name('grants.detail');