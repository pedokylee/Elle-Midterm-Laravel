<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/patients', PatientController::class)->name(['index']);
Route::get('/doctors', DoctorController::class)->name(['index']);
Route::get('/appointments', AppointmentController::class)->name(['index']);

