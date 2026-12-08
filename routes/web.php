<?php

use App\Http\Controllers\Test;
use Illuminate\Support\Facades\Route;

Route::get('/',[Test::class, 'homepage']);


Route::get('/about', [Test::class, 'about']);


