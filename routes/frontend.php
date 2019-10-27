<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'frontend.'], function () {
    Route::group(['middleware' => ['guest']], function () {
        Route::post('/', 'Frontend\Auth\LoginController@login')->name('auth');
        Route::get('/login', 'Frontend\Auth\LoginController@loginForm')->name('login');
        Route::get('/logout', 'Frontend\Auth\LoginController@logout')->name('logout');
    });
    Route::group(['middleware' => ['community']], function () {
        Route::get('/', 'Frontend\Search\SearchController@index')->name('home');
        Route::group(['as' => 'search.'], function () {
            Route::get('/search', 'Frontend\Search\SearchController@index')->name('index');
            Route::get('/search', 'Frontend\Search\SearchController@search')->name('search');
        });
        Route::group(['as' => 'grant.'], function () {
            Route::get('grant/{slug}', 'Frontend\Grant\GrantController@index')->name('index');
        });
    });
});
