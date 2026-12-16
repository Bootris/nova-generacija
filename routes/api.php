<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SettingsController;
use Illuminate\Support\Facades\Route;

/*
| Public read-only content API for headless frontends (site-core contract).
| The Blade site in this repo does not use it. `?lang=en` returns English
| text (falling back to Serbian). Changing a response shape means a new
| /v2 group — /v1 stays.
*/
Route::prefix('v1')->middleware('setlocale')->group(function () {
    Route::get('settings', [SettingsController::class, 'show']);

    Route::get('posts', [PostController::class, 'index']);
    Route::get('posts/{slug}', [PostController::class, 'show']);
    Route::get('categories', [CategoryController::class, 'index']);

    Route::post('contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1');
});
