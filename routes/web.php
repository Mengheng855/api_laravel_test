<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(UserController::class)->group(function(){
    Route::get('/', 'showLogin')->name('login');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/login', 'addLogin')->name('login');
    Route::post('/register', 'addRegister')->name('register');
});

Route::middleware('auth')->group(function(){
    Route::get('/admin', function () {
        return view('admin.admin');
    });
    Route::get('/user', function () {
        return view('user.user');
    });
});
