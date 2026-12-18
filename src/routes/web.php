<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\SommeController;
use App\Http\Controllers\SommeServiceController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
Route::get("/somme/{x}/{y}",[SommeController::class,"index"])->name("somme");
Route::get("/somme-service/{x}/{y}",[SommeServiceController::class,"index"])->name("somme-service");
