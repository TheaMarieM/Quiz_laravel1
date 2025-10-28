<?php

use Illuminate\Support\Facades\Route; // <-- ADDED: The Route facade must be imported
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;


// Redirect root to the movie index page
Route::get('/', fn() => redirect()->route('movies.index'));

// Movie resource routes (index, create, store, show, edit, update, destroy)
Route::resource('movies', MovieController::class);


Route::resource('movies.reviews', ReviewController::class)
    ->only(['store', 'edit', 'update', 'destroy']);
