<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $books = Book::with('category')->latest()->paginate(12);
    return view('welcome', compact('books'));
})->name('home');

Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class);