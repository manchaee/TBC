<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DetectionController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/detection', [DetectionController::class, 'index'])->name('detection.index');
Route::post('/detection', [DetectionController::class, 'analyze'])->name('detection.analyze');
