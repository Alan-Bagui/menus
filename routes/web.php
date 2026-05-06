<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/fotos', [MenuController::class, 'photos'])->name('photos');
Route::get('/contacto', [MenuController::class, 'contact'])->name('contact');