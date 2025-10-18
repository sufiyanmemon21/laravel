<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class usercontroller extends Controller
{
    function home(){
        $student = "mauviya";
        return view ('welcome',['userName'=> $student]); 
    }
    function hello(){
        return view ('about'); 
    }
    function contact(){
        return view ('contact'); 
    }
    function form(){
        return view ('form'); 
    }
}

