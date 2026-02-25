<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;


// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);



// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::get('/test', function () {
        echo "test ";
    });
    //Route::apiResource('users', UserController::class);
    // Example protected resource routes 

});

Route::apiResource('users', UserController::class);




// Route::get('/test222', function () {
//    echo "test ";
// });



// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
