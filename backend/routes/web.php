<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\SolutionController as AdminSolutionController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('blog.index');
});

// Public Blog Pages
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('portfolios', AdminPortfolioController::class)->except(['show']);
        Route::resource('blogs', AdminBlogController::class)->except(['show']);
        Route::resource('solutions', AdminSolutionController::class)->except(['show']);
        Route::get('solutions/{solution}/content', [AdminSolutionController::class, 'manageContent'])->name('solutions.content');
        Route::post('solutions/{solution}/items', [AdminSolutionController::class, 'storeItem'])->name('solutions.items.store');
        Route::delete('solutions/{solution}/items/{item}', [AdminSolutionController::class, 'destroyItem'])->name('solutions.items.destroy');
        Route::post('solutions/{solution}/media', [AdminSolutionController::class, 'storeMedia'])->name('solutions.media.store');
        Route::delete('solutions/{solution}/media/{media}', [AdminSolutionController::class, 'destroyMedia'])->name('solutions.media.destroy');
    });
});
