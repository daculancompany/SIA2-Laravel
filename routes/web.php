<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NameController;

Route::get('/', function () {
   echo "homepage";
   // return view('welcome');
});


























Route::get('/contact', function () {
   echo "page loaded";
});
Route::get('/about_us', function () {
   return view("pages/about");
});

Route::get('/contact-us', function () {
   return view("pages/contact");
});

// Route::get('/test', function () {
//      return view('pages/test');
// });


Route::get('/test', [NameController::class, 'display']);


Route::get('/users', [UserController::class, 'index']);