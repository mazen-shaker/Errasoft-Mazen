<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/',[PostController::class, 'index']);
Route::get('show/{id}',[PostController::class, 'show'])->name('show');
Route::post('search',[PostController::class, 'search'])->name('search');
Route::post('add/tag',[PostController::class, 'addTag'])->name('add.tag');
Route::get('remove/tag/{id}/{tag}',[PostController::class, 'removeTag'])->name('remove.tag');
Route::post('filter',[PostController::class, 'filter'])->name('filter');
