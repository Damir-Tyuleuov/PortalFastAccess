<?php

use App\Http\Controllers\Personal\IndexController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','App\Http\Controllers\Main\IndexController@index')->name('home');

Route::group(['prefix' => 'main'], function(){
    Route::get('/','App\Http\Controllers\Main\IndexController@index')->name('Main.index');

    Route::group(['prefix' => 'doc'], function(){
        Route::get('/','App\Http\Controllers\Main\Doc\IndexController@index')->name('Doc.index');
    });

    Route::group(['prefix' => 'heals'], function(){
        Route::get('/','App\Http\Controllers\Main\Heals\IndexController@index')->name('Heals.index');
    });

    Route::group(['prefix' => 'mail'], function(){
        Route::get('/','App\Http\Controllers\Main\Mail\IndexController@index')->name('Mail.index');
    });

    Route::group(['prefix' => 'mail'], function(){
        Route::get('/','App\Http\Controllers\Main\Mail\IndexController@index')->name('Mail.index');
    });

    Route::group(['prefix' => 'paragraf'], function(){
        Route::get('/','App\Http\Controllers\Main\Paragraf\IndexController@index')->name('Paragraf.index');
    });

    Route::group(['prefix' => 'egov'], function(){
        Route::get('/','App\Http\Controllers\Main\Egov\IndexController@index')->name('Egov.index');
    });
    Route::group(['prefix' => 'zakup'], function(){
        Route::get('/','App\Http\Controllers\Main\GosZakup\IndexController@index')->name('Zakup.index');
    });

});

Route::group(['prefix' => 'personal'], function(){
    Route::get('/','App\Http\Controllers\Personal\IndexController')->name('Personal.index');
    Route::get('/{personal}','App\Http\Controllers\Personal\ShowController')->name('Personal.show');
});

Route::group(['prefix' => 'audit'], function(){
    Route::get('/','App\Http\Controllers\Audit\IndexController@index')->name('Audit.index');
});
