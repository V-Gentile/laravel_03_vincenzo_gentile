<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DigimonController;


Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/chi-siamo', [PublicController::class, 'chisiamo'])->name('chisiamo');

Route::get('/chi-siamo/dettagli/{name}',[PublicController::class, 'chisiamodettagli'])->name('chisiamodettagli');

Route::get('/servizi', [PublicController::class, 'servizi'])->name('servizi');

Route::get('/digidex', [DigimonController::class, 'digidex'])->name('digimon.list');

Route::get('/digimon/dettagli/{mon}', [DigimonController::class, 'digimondettagli'])->name('digimon.dettagli');
