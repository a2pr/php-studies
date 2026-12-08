<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('show', [HomeController::class, 'show'])->name('home.show');

Route::get('/about', function () {
    return view('about');
});
Route::get('/about/{user}', function ($user) {
    return view('about', ['data' => $user]);
});

Route::get('/contact', function () {
    return view('contact');
});

#Route::view('/welcome', 'welcome');

Route::redirect('/welcome', '/');

Route::get('user', [UserController::class, 'index']);
Route::get('get-user', [UserController::class, 'getUser']);
Route::get('user-details/{name}', [UserController::class, 'details'])->name('user.details');
Route::get('welcome-user', [UserController::class, 'welcome']);
Route::view('/add-user', 'add-user');
Route::post('/add-user', [UserController::class, 'add']);

$type = 'admin';
#Route::view('login', 'login', ['type' => $type]);
Route::view('signup', 'signup');
Route::view('register', 'signup');

/*Route::get('login/{type}', function ($type) {
    return view('login', ['type' => $type]);
});*/

Route::get('login', [\App\Http\Controllers\AuthController::class, 'login']);

Route::prefix('student')->group(function () {
    Route::view('register', 'student.register');
    Route::view('/', 'home');
    Route::get('show', [HomeController::class, 'show']);
});
