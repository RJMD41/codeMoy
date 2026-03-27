<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;  

use App\Http\Controllers\SuscripcionController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\HomeController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/registrar', function () {
    return view('register');
});

Route::get('/asistencia', function () {
    return view('layouts.attendance');
});
Route::get('/home',function (){
    return view ('home');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/suscripcion', [SuscripcionController::class, 'store']);
    Route::get('/buscarClientes', [ClientesController::class, 'buscar']);
});

Route::post('/asistencias/store', [AsistenciaController::class, 'store'])
    ->name('asistencias.store');

Route::post('/asistencias/store-individual', [AsistenciaController::class, 'storeIndividual'])
    ->name('asistencias.store-individual');