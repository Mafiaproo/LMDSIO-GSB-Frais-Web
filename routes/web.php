<?php

use App\Http\Controllers\FraisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FraisHFController;

// ROUTES GET

Route::get('/', function () {
    return view('home');
});

Route::get('/connecter', [ \App\Http\Controllers\VisiteurController::class, 'Login']);

Route::get('/deconnecter', [\App\Http\Controllers\VisiteurController::class, 'logout']);

Route::get('/listerFrais', [FraisController::class, 'listFrais']);

Route::get('/ajouterFrais', [FraisController::class, 'addFrais']);

Route::get('/editerFrais/{id}', [FraisController::class, 'editFrais']);

Route::get('/supprimerFrais/{id}', [FraisController::class, 'supprFrais']);

Route::get('/listerFraisHF/{id}', [FraisHFController::class, 'listFraisHF']);

Route::get('/ajouterFraisHF/{id}', [FraisHFController::class, 'addFraisHF'])->name('addFraisHF');

// ROUTES POST

Route::post('/authentifier', [\App\Http\Controllers\VisiteurController::class, 'auth']);

Route::post('/validerFrais', [FraisController::class, 'validFrais']);

// ROUTES DELETE


