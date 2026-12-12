<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Controllers\HasMiddleware;

/*
Route::get('/', function () {
    // return view('welcome');
    return view('posts.index');
})->name('home');
*/
// Route::view('/', 'posts.index')->name('home');

// Route::redirect('/', 'posts')->name('home');
Route::redirect('/', 'posts');

Route::resource('posts', PostController::class);

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware('guest')->group(function() {
    Route::view('/register', 'auth.register')->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::view('/login', 'auth.login')->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

/*
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
*/
// Route::view('/register', 'auth.register')->middleware('guest')->name('register');


