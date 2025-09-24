<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/students/create', [StudentController::class , 'create'])->name('student.create'); // Create Student
Route::post('/students',[StudentController::class , 'store'])->name('student.store'); // Store Student 
Route::get('/students/create/{id}', [StudentController::class , 'show'])->name('student.show'); // Show Student




