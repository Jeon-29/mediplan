<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Page
Route::get('/dashboard', function (){
    return view('dashboard');
})->name('dashboard');

// task page
Route::get('/tasks', function (){
    return view('tasks');
})->name('tasks');

// add task page
Route::get('/add-task', function (){
    return view('add-task');
})->name('add-task');

// calendar page
Route::get('/calendar', function () {
    return view('calendar');
})->name('calendar');

// profile page
Route::get('/profile', function (){
    return view('profile');
})->name('profile');
