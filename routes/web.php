<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserController::class);

Route::post('api/fetch-states', [LocationController::class, 'fetchState']);

Route::post('api/fetch-cities', [LocationController::class, 'fetchCity']);