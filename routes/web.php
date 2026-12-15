<?php


use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/',[UserController::class, 'showCorrectHomePage'])->name('login');
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class,'login']);
Route::post('/logout', [UserController::class, 'logout']);
Route::get('/manage-avatar', [UserController::class, 'manageAvatarForm'])->middleware('auth');
Route::post('/manage-avatar', [UserController::class, 'storeAvatar'])->middleware('auth');


// Post related 

Route::get('/create-post', [PostController::class, 'create'])->middleware('auth');
Route::post('/create-post', [PostController::class, 'store'])->middleware('auth');
Route::get('/posts/{post}', [PostController::class, 'show'])->middleware('auth');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('can:update,post');
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('can:update,post');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->middleware('auth');

// profile related


Route::get('/profile/{user:username}', [UserController::class ,'user_posts'])->middleware('auth');