<?php

use App\Http\Controllers\AgusControler;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/agus', [AgusControler::class, 'index'])->name('agus');
