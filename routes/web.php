<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(UserController::class)->group(function (){
    Route::get('users','index')->name('users.index');
    
    Route::get('users/edit/{id}','edit')->name('user.edit');
    Route::put('/users/update','update')->name('users.update');

    Route::delete('users/delete/{id}','destroy')->name('user.destroy');

});