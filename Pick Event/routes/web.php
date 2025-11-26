<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/event/en-kinmin', function () {
    return view('event.kinmin');
})->name('event.kinmin');

Route::post('/sign-up', [ClientController::class, 'signup'])->name('signup');
