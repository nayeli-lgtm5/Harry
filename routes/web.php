<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HarryController;

Route::get('/', [HarryController::class, 'home'])->name('harry.home');
Route::get('/personajes', [HarryController::class, 'gallery'])->name('harry.gallery');
Route::get('/hechizos', [HarryController::class, 'spells'])->name('harry.spells');
