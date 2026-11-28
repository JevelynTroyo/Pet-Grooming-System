<?php

use Illuminate\Support\Facades\Route;
use App\Https\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello from IT 373';
});

Route::get('/books/{id}', function ($id) {
    return 'You asked for the book number' .$id;
});

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');
