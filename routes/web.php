<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::view('/prototype/login', 'prototypes.login')->name('prototype.login');
    Route::view('/prototype/dashboard', 'prototypes.dashboard')->name('prototype.dashboard');
}
