<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\IndexController;

Route::get('/', function () {
    return redirect('/login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    
    Route::get('/index', function () {
        return view('index');
    })->name('index');

Route::resource('patients', PatientController::class);
Route::resource('doctors', DoctorController::class);
Route::resource('specialties', SpecialtyController::class);
Route::resource('users', UserController::class);
Route::resource('appointments', AppointmentController::class);
Route::get('/index', [IndexController::class, 'index'])->name('index');

Route::view('/reports', 'reports.index')->name('reports');
Route::view('/settings', 'settings.index')->name('settings');

});
