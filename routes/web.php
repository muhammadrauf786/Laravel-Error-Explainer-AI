<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// A route to test the error handling
Route::get('/fail', function () {
    throw new \Exception("Testing the AI Error Explainer!");
});
