<?php

use App\Http\Controllers\MoviesController;
use Illuminate\Support\Facades\Route;


// steps for MOVIES CRUD 
Route::get('movies/', [MoviesController::class, 'index'])->name('home');

Route::post('movies/store', [MoviesController::class, 'store'])->name('movies.store');


Route::get("actors", function () {
    return view("pages.actors");
})->name('actors');


Route::get("my-reviews", function () {
    return view("pages.my-reviews");
})->name('my-reviews');


Route::get("/", function () {
    return view("pages.auth.login");
})->name('login');

Route::get("register", function () {
    return view("pages.auth.register");
})->name('register');


Route::get("movie/{id}", function () {
    $movie_name = "Inception"; // Replace with the actual movie name based on the ID 
    return view("pages.show-movie", compact('movie_name'));
})->name('movie')->middleware('auth');