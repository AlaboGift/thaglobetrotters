<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function(){
    Route::get('/login', 'login');
    Route::get('/forgot', 'forgot')->name('forgot');
    Route::post('/forgot', 'postForgot')->middleware('throttle:5,1');
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'postLogin');
    Route::redirect('/reset-password', '/forgot');
    Route::get('/reset-password/{token}', 'resetPassword')->name('password.reset');
    Route::post('/reset-password', 'postResetPassword')->middleware('throttle:10,1');
});