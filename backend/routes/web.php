<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::get('/', 'PublicController@search')->name('public.search');

Route::get('/dashboard', 'HomeController@index')->middleware('auth')->name('dashboard');

Route::resource('users','UserController')->middleware('auth');

Route::get('/home', 'HomeController@index')->middleware('auth')->name('home');

Route::middleware('auth')->group(function(){
    Route::get('orders/trash','OrderController@trash')->name('orders.trash');
    Route::patch('orders/{id}/restore','OrderController@restore')->name('orders.restore');
    Route::delete('orders/{id}/force','OrderController@forceDelete')->name('orders.forceDelete');
    Route::post('orders/{order}/photo','OrderController@uploadPhoto')->name('orders.photo');
    Route::patch('orders/{order}/status','OrderController@changeStatus')->name('orders.status');
    Route::resource('orders','OrderController');
});
