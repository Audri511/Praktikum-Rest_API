<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Import arahkan ke folder Api
use App\Http\Controllers\Api\BookController; 

Route::get('/books/sort', [BookController::class, 'sortByYear']);
Route::get('/books/range', [BookController::class, 'filterByRange']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/search', [BookController::class, 'search']);
Route::get('/books/filter/year', [BookController::class, 'filterByYear']);
Route::get('/books/filter', [BookController::class, 'filterByPublisherAndAuthor']);