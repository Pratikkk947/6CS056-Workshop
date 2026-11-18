
<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('welcome');
});

// Student CRUD
Route::resource('students', StudentController::class);

// Course CRUD
Route::resource('courses', CourseController::class);
