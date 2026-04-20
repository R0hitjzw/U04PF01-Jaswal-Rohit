<?php

use App\Http\Controllers\LlibreController;
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('llibres.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('llibres.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('llibres', LlibreController::class);
    Route::resource('categories', CategoriaController::class);
});

require __DIR__.'/auth.php';