<?php

use App\Http\Controllers\AgusControler;
use App\Http\Controllers\BayuController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/agus', [AgusControler::class, 'index'])->name('agus');
Route::get('/bayu', [BayuController::class, 'index'])->name('bayu');
