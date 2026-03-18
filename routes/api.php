<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

// Rutas API para Angular
Route::apiResource('projects', ProjectController::class);
Route::apiResource('students', StudentController::class);
Route::apiResource('teachers', TeacherController::class);

//
Route::get('semesters', function() {
    return App\Models\Semester::all();
});

Route::get('shifts', function() {
    return App\Models\Shift::all();
});