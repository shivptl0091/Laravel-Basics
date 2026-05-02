<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/shiv",function ()  {
    return view("shiv");
});

Route::resource('posts', PostController::class);

Route::resource('staff', StaffController::class);
