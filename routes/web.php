<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ContactController;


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
 Route::get('/', [Controller::class, 'home'])->name('home');
 Route::get('/about', [Controller::class, 'about']);
 Route::get('/categories', [Controller::class, 'categories']);
 Route::get('/recipes', [Controller::class, 'recipes']);
 Route::get('/contact', [Controller::class, 'contact'])->name('contact');

 // Auth - custom
 Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
 Route::post('/login', [AuthController::class, 'fom_data'])->name('login-submit');

 Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
 Route::post('/register', [AuthController::class, 'form'])->name('register-submit');

 Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 Route::post('/contact-store', [Controller::class, 'store'])->name('contact-store');

Route::post('/contact-store', [ContactController::class, 'store'])->name('contact.store');
// Route::get('/', function () {
//     return view('welcome');
// });

