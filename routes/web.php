<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('exhibitions.index'));

Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    //wrapped routes in auth middleware so only logged in users can create, edit and delete.
    Route::resource('museums', MuseumController::class)->except(['show']);
    Route::resource('exhibitions', ExhibitionController::class)->except(['index', 'show']);
});
