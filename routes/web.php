<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Root route
Route::get('/', function () {
    return view('welcome');
});

// Broadcasting authentication
Broadcast::routes(['middleware' => ['web', 'auth:sanctum']]);

// SPA Routes - All other routes should return the welcome view for Vue Router to handle
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
