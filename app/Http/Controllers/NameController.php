<?php

namespace App\Http\Controllers;



class NameController extends Controller
{
    public function display()
    {
        //return "uSERS";
        $data['name'] = 'Jhon';
        return view('pages.test', $data);
    }
}
