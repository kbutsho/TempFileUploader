<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::post('/upload-temp', [ProductController::class, 'uploadTemp'])->name('upload.temp');
Route::post('/', [ProductController::class, 'submit'])->name('form.submit');
