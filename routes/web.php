<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BenchmarkController;

Route::get('/', function () {
    return redirect('/benchmark');
});

Route::prefix('benchmark')->group(function () {
    Route::get('/', function () {
        return view('benchmark');
    });
    Route::get('/without-cache', [BenchmarkController::class, 'withoutCache']);
    Route::get('/with-cache', [BenchmarkController::class, 'withCache']);
    Route::get('/compare', [BenchmarkController::class, 'compare']);
    Route::post('/clear-cache', [BenchmarkController::class, 'clearCache']);
});
