<?php

use App\Http\Controllers\AgusControler;
use App\Http\Controllers\BayuController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\JasController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/agus', [AgusControler::class, 'index'])->name('agus');
Route::get('/bayu', [BayuController::class, 'index'])->name('bayu');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->whereNumber('customer')->name('customers.edit');
Route::get('/customers/{customer}', [CustomerController::class, 'show'])->whereNumber('customer')->name('customers.show');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->whereNumber('customer')->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->whereNumber('customer')->name('customers.destroy');

Route::get('/jas', [JasController::class, 'index'])->name('jas.index');
Route::post('/jas', [JasController::class, 'store'])->name('jas.store');
Route::get('/jas/{jas}/edit', [JasController::class, 'edit'])->whereNumber('jas')->name('jas.edit');
Route::get('/jas/{jas}', [JasController::class, 'show'])->whereNumber('jas')->name('jas.show');
Route::put('/jas/{jas}', [JasController::class, 'update'])->whereNumber('jas')->name('jas.update');
Route::delete('/jas/{jas}', [JasController::class, 'destroy'])->whereNumber('jas')->name('jas.destroy');
