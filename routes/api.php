<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\TranslationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:api-login')
            ->name('api.v1.auth.login');
    });

    Route::middleware(['auth:sanctum', 'throttle:api-translations'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');

        Route::prefix('translations')->group(function () {
            Route::get('/', [TranslationController::class, 'index'])->name('api.v1.translations.index');
            Route::get('{id}', [TranslationController::class, 'show'])->name('api.v1.translations.show');
            Route::post('/', [TranslationController::class, 'store'])->name('api.v1.translations.store');
            Route::put('{id}', [TranslationController::class, 'update'])->name('api.v1.translations.update');
            Route::delete('{id}', [TranslationController::class, 'destroy'])->name('api.v1.translations.destroy');
            Route::get('export/all', [TranslationController::class, 'export'])->name('api.v1.translations.export');
        });
    });
});
