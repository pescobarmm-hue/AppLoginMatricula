<?php



use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\HomeController;



Route::get('/', function () {

  return view('welcome');

});



// Auth Laravel UI

Auth::routes();



// Home

Route::get('/home', [HomeController::class, 'index'])->name('home');



// Google Login

Route::get('/login/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/login/google/callback', [LoginController::class, 'handleGoogleCallback']);



// Dashboard protegido

Route::middleware('auth')->get('/dashboard', function () {

  return view('dashboard');

});

