<?php

use App\Http\Controllers\Test;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/',[UserController::class, 'showCorrectHomePage']);
Route::get('/about', [Test::class, 'about']);


Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class,'login']);


