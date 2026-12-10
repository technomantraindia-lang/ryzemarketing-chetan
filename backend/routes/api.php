<?php

use App\Http\Controllers\Api\ContentController;
use Illuminate\Support\Facades\Route;

Route::get('/portfolios', [ContentController::class, 'portfolios']);
Route::get('/blogs', [ContentController::class, 'blogs']);
Route::get('/blogs/{slug}', [ContentController::class, 'blogShow']);
Route::get('/solutions', [ContentController::class, 'solutions']);
Route::get('/solutions/{slug}', [ContentController::class, 'solutionShow']);
