<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return response()->json([
        'success' => false,
        'message' => 'Invalid credentials',
        'errors'  => [],
    ]);
})->name('login');
Route::get('/', function () {
    return view('welcome');
});
