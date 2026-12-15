
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Workshop 5: Course search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Workshop 5: Student data and pagination
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Existing student CSV routes
    Route::get('/students/export/csv', [StudentController::class, 'exportCsv'])
        ->name('students.export');

    Route::post('/students/import/csv', [StudentController::class, 'importCsv'])
        ->name('students.import');

    // Existing resource routes
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});
