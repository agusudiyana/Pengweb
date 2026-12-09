<?php

use App\Http\Controllers\AgusControler;
use App\Http\Controllers\BayuController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/agus', [AgusControler::class, 'index'])->name('agus');
Route::get('/bayu', [BayuController::class, 'index'])->name('bayu');
Route::post('/bayu', [BayuController::class, 'store'])->name('bayu.store');
Route::get('/bayu/{customer}/edit', [BayuController::class, 'edit'])->whereNumber('customer')->name('bayu.edit');
Route::get('/bayu/{customer}', [BayuController::class, 'show'])->whereNumber('customer')->name('bayu.show');
Route::put('/bayu/{customer}', [BayuController::class, 'update'])->whereNumber('customer')->name('bayu.update');
Route::delete('/bayu/{customer}', [BayuController::class, 'destroy'])->whereNumber('customer')->name('bayu.destroy');
