<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// TEST ROUTE
Route::get('/test', function(){
    return "API OK";
});

// GOOGLE AUTH
Route::get('/auth/google',[AuthController::class,'redirect']);
Route::get('/auth/google/callback',[AuthController::class,'callback']);