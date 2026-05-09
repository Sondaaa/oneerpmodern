<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Route::get('/agents', [AgentController::class, 'index']);
    return view('welcome');
});
