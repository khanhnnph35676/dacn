<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;

use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('home', function () {
        return view('admin.home');
    })->name('adminHome');
    Route::get('list-users', [UserController::class,'index'])->name('listUsers');
    Route::get('create-user', [UserController::class,'createUser'])->name('createUser');
    Route::get('update-user', [UserController::class,'updateUser'])->name('updateUser');

    Route::get('list-categories', [CategoryController::class,'listCategories'])->name('listCategories');

});
