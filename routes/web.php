<?php
use App\Http\Controllers\Admin\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [App\Http\Controllers\Admin\UsersController::class, 'index']);
    Route::resource('users', UsersController::class);
