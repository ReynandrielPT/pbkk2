<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;

Route::get('/', function () { return view('welcome'); })->name('welcome');

Route::get('register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::get('login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('calculator', [CalculatorController::class, 'index'])->name('calculator');
    Route::post('calculator/calc', [CalculatorController::class, 'calculate'])->name('calculator.calc');
    Route::post('calculator/save', [CalculatorController::class, 'save'])->name('calculator.save');

    Route::get('calculator/recover/{index}', [CalculatorController::class, 'recover'])->name('calculator.recover');
    Route::get('calculator/session/delete/{index}', [CalculatorController::class, 'deleteSessionHistory'])->name('calculator.session.delete');

    Route::get('calculator/saved/recover/{id}', [CalculatorController::class, 'recoverSavedHistory'])->name('calculator.saved.recover');
    Route::get('calculator/saved/delete/{id}', [CalculatorController::class, 'deleteSavedHistory'])->name('calculator.saved.delete');
});