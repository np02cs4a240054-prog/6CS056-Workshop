<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Student Management
Route::resource('students', StudentController::class);

// Course Management
Route::resource('courses', CourseController::class);
