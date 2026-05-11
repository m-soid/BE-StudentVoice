<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;


Route::post('/login', [AuthenticatedSessionController::class, 'store']);


Route::apiResource('posts', \App\Http\Controllers\Api\PostController::class);


Route::middleware(['auth:sanctum'])->group(function () {
    

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    
   
    
});


Route::post('/register', [RegisteredUserController::class, 'store']);