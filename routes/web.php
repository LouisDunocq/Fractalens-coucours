<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\FractaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/inscription', function () {
    return view('auth.register');
});

Route::get('/connection', function () {
    return view('auth.login');
});


Route::get('/', [FractaleController::class, 'accueil'])->name('home');


Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::post('/fractales', [FractaleController::class, 'enregistrer'])->name('fractales.enregistrer');
    Route::get('/fractales/creer', [FractaleController::class, 'creer'])->name('fractales.creer');
    Route::delete('/fractales/{fractale}', [FractaleController::class, 'destroy'])->whereNumber('fractale')->name('fractales.destroy');
    Route::get('/fractales/{fractale}/avis/create', [AvisController::class, 'create'])->name('avis.create');
    Route::post('/fractales/{fractale}/avis', [AvisController::class, 'enregistrer'])->name('avis.enregistrer');

    Route::get('/avis/{avis}/modifier', [AvisController::class, 'edit'])->name('avis.edit');
    Route::put('/avis/{avis}', [AvisController::class, 'update'])->name('avis.update');
    Route::delete('/avis/{avis}', [AvisController::class, 'destroy'])->name('avis.destroy');
});

Route::get('/fractales/{fractale}', [FractaleController::class, 'show'])
    ->whereNumber('fractale')
    ->name('fractales.show');
Route::get('/classement', [FractaleController::class, 'classement'])->name('classement');
Route::get('/fractales', [FractaleController::class, 'index'])->name('fractales.index');

