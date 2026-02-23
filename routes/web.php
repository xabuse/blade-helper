<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('home');

Route::resource('projects', ProjectController::class)->middleware(['auth', 'verified']);


require __DIR__.'/settings.php';
