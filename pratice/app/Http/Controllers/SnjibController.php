<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SnjibController extends Controller
{
    public function index(){
        $name="sanjib";
        return view('welcome',['name'=>$name]);
    }
}


// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class WelcomeController extends Controller
// {
//     public function show()
//     {
//         $name = "Sanjib";
//         return view('welcome', ['name' => $name]);
//     }
// }

