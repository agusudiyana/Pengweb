<?php

use App\Http\Controllers\BayuController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/bayu', [BayuController::class, 'index'])->name('bayu');
