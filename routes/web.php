<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;



Route::name('frontend.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/categories', [CategoryController::class, 'categories'])->name('categories');
    Route::get('/profile', [UserProfileController::class, 'profile'])->name('profile');
    Route::get('/blog/show', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');

    Route::get('about', [PagesController::class, 'about'])->name('about');
    Route::get('contact', [PagesController::class, 'contact'])->name('contact');
});

