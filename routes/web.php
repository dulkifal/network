<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('clients', ClientController::class);

// Additional routes for API if needed later
Route::prefix('api')->group(function () {
    // API routes will go here
});