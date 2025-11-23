<?php

use App\Http\Controllers\FiliereResourceController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\UeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource("filiere", FiliereResourceController::class);
Route::apiResource("niveau", NiveauController::class);
Route::apiResource("ue", UeController::class);
Route::apiResource("filieres", FiliereController::class);
