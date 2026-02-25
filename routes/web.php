<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NameController;

Route::get('/', function () {
   echo "homepage";
  // return view('aboutus');
});



// Route::get('/aboutus', function () {
//   return view('hello');
// });





Route::get('/login', function () {
   echo "Need to login to access this page";
})->name('login');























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