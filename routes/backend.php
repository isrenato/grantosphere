<?php

use Illuminate\Support\Facades\Route;
Route::group(['prefix' => 'backend'], function () {
    Route::group(['middleware' => ['guest']], function () {
        Route::get('/', 'Auth\LoginController@loginForm')->name('login');
        Route::post('/', 'Auth\LoginController@login')->name('auth');
    });
});
