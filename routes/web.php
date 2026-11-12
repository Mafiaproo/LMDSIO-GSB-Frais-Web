<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/connecter', [ \App\Http\Controllers\VisiteurController::class, 'Login']);

Route::post('/authentifier', [\App\Http\Controllers\VisiteurController::class, 'auth']);

Route::get('/deconnecter', [\App\Http\Controllers\VisiteurController::class, 'logout']);
