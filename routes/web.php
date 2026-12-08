<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\RayonController;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('murids', MuridController::class)->middleware('checkrole:admin,user');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/', function () {
    return view('welcome');
});

    Route::middleware('checkrole:admin')->group(function () {
        Route::resource('rombels', RombelController::class);
        Route::resource('rayons', RayonController::class);
    });
});
