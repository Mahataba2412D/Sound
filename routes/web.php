<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\MusicController;
use App\Http\Controllers\User\VideoController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\AlbumController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/



// Authentication Routes
/* Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); */

Route::get("/" , [AuthController::class,"Register"]);
Route::get("/Login" , [AuthController::class,"Login"]);
Route::POST("/Registerdata" , [AuthController::class,"Registerdata"]);
Route::POST("/Userlogin" , [AuthController::class,"Userlogin"]);
Route::POST("/logout" , [AuthController::class,"logout"])->name("logout");

// User Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('user.home');

    // Music Routes
    Route::get('/music', [MusicController::class, 'index'])->name('user.music.index');
    Route::get('/play/{id}', [MusicController::class, 'show'])->name('user.play');
    Route::post('/review/store', [ReviewController::class, 'store'])->name('user.review.store');

    // Video Routes
    Route::get('/videos', [VideoController::class, 'index'])->name('user.videos.index');
    Route::get('/video/{id}', [VideoController::class, 'show'])->name('user.video.show');

    // Album Routes
    Route::get('/albums', [AlbumController::class, 'index'])->name('user.albums.index');
    Route::get('/album/{id}', [AlbumController::class, 'show'])->name('user.albums.show');

    // Global Search Route
    Route::get('/search', [\App\Http\Controllers\User\SearchController::class, 'index'])->name('search');

    // Profile Routes
    Route::get('/profile', [\App\Http\Controllers\User\ProfileController::class, 'show'])->name('user.profile');
    Route::get('/profile/edit', [\App\Http\Controllers\User\ProfileController::class, 'edit'])->name('user.profile.edit');
    Route::post('/profile/update', [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('user.profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\User\ProfileController::class, 'changePassword'])->name('user.profile.password');
});

// Admin Protected Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
    Route::name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Resource Routes
        Route::resource('music', \App\Http\Controllers\Admin\MusicController::class);
        Route::resource('videos', \App\Http\Controllers\Admin\VideoController::class);
        Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('artists', \App\Http\Controllers\Admin\ArtistController::class);
        Route::resource('languages', \App\Http\Controllers\Admin\LanguageController::class);
        Route::resource('genres', \App\Http\Controllers\Admin\GenreController::class);
        Route::resource('albums', \App\Http\Controllers\Admin\AlbumController::class);

        // Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});