<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\UnitController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API (consumed by the Next.js frontend)
|--------------------------------------------------------------------------
*/
Route::get('/units', [UnitController::class, 'index']);
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/content', [ContentController::class, 'show']);
Route::post('/contact', [ContactController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Admin API (CMS)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    // Auth — login is throttled and unauthenticated.
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::get('/content', [AdminContentController::class, 'index']);
        Route::put('/content/{section}', [AdminContentController::class, 'update'])
            ->whereIn('section', ['hero', 'about', 'residents', 'owners', 'reviews', 'footer', 'units']);

        Route::post('/media', [MediaController::class, 'store']);
        Route::get('/export', [AdminContentController::class, 'export']);
        Route::get('/contacts', [AdminContactController::class, 'index']);
    });
});
