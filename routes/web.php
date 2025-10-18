<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\usercontroller;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('home', function () {
//     return view('home');
// });

// Route::view('about','about');
// Route::view('contact','contact');

Route::get('home', [usercontroller::class, 'home']); 
Route::get('about', [usercontroller::class, 'hello']); 
Route::get('contact', [usercontroller::class, 'contact']); 
Route::get('form', [studentcontroller::class, 'create']); 
Route::post('register-student', [studentcontroller::class, 'Register']); 
