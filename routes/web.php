<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::view('newuser','/adduser');

Route::post('/add',[StudentController::class,'addUser'])->name('add.user');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users',[StudentController::class,'showUsers'])->name('showAllUsers');

Route::get('/singleUser/{id}',[StudentController::class,'singleUser'])->name('view.user');

Route::get('/delete/{id}',[StudentController::class,'deleteUser'])->name('delete.user');



Route::post('/update',[StudentController::class,'updateUser'])->name('update.user');
