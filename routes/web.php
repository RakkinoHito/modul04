<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Models\Book;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
   
    Route::get('/', function () {
        $books = Book::paginate(8);
        return view('welcome', compact('books'));
    });

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);
   
});