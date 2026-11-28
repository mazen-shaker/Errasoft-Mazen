<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('about', [AboutController::class, 'index']);
Route::get('contact', [ContactController::class, 'index']);
