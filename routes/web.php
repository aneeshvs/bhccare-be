<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Load balancer health check. Does not touch the database, so a short
// database blip does not take every container out of service at once.
Route::get('/health', function () {
    return response()->json(['status' => 'ok'])->header('Cache-Control', 'no-store');
});
