<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\SommeController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
Route::get("/somme/{x}/{y}",[SommeController::class,"index"])->name("somme");
