<?php

namespace App\Http\Controllers;
use App\Models\User;


use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $users = User::all(); // Fetch data from Model
        return view('users', compact('users')); // Send to View
    }

}
