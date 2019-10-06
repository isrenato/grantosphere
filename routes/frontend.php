<?php

use Illuminate\Support\Facades\Route;
Route::group(['as' => 'frontend.'], function () {
    Route::group(['as' => 'search.'], function () {
        Route::get('/', 'Frontend\Search\SearchController@index')->name('index');
        Route::get('/search', 'Frontend\Search\SearchController@search')->name('search');
    });

    Route::group(['as' => 'grant.'], function () {
        Route::get('grant/{slug}', 'Frontend\Grant\GrantController@index')->name('index');
    });
});
