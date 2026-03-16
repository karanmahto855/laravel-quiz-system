<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('admin-login', function () {
    return view('admin-login');
})->name('admin.login.form');

Route::get('welcome',function(){
    return view('welcome');
});

Route::post('admin-login', [AdminController::class, 'login'])->name('admin.login');
Route::get('dashboard', [AdminController::class, 'dashboad']);
Route::get('admin-categories', [AdminController::class, 'categories']);
Route::get('admin-logout', [AdminController::class, 'logout']);
Route::post('add-category', [AdminController::class, 'addCategory']);


