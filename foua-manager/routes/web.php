<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', function () {
    if(Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

// Routes d'Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('auth.showLogin');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('auth.loginProcess');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('auth.showRegister');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('auth.registerProcess');

Route::get('/logout',[AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
});


Route::get('/courses', [CoursesController::class, 'indexCourses'])->name('courses.index');
Route::get('/course/{slug}', [CoursesController::class, 'showCourses'])->name('courses.show');
