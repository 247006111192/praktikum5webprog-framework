<?php

use App\Http\Controllers\MatkulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/matkuls', [MatkulController::class, 'index'])->name('matkuls.index');
Route::post('/matkuls', [MatkulController::class, 'store'])->name('matkuls.store');
Route::put('/matkuls/{matkul}', [MatkulController::class, 'update'])->name('matkuls.update');
Route::delete('/matkuls/{matkul}', [MatkulController::class, 'destroy'])->name('matkuls.destroy');
