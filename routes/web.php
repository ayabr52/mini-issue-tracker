<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', function () {
    return 'API is working';
});




    Route::get('/test-log', function () {
        Log::info('Log test from Ayah');
        return 'Log written';
    });

