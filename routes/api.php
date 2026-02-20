<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;


// Route::get('/test', function () {
//    echo "test ";
// });


// Route::get('/test222', function () {
//    echo "test ";
// });



// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::apiResource('users', UserController::class);

