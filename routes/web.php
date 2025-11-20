<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HarryController;

Route::get('/', [HarryController::class, 'home'])->name('harry.home');
Route::get('/personajes', [HarryController::class, 'personajes'])->name('harry.personajes');
Route::get('/hechizos', [HarryController::class, 'hechizos'])->name('harry.hechizos');
