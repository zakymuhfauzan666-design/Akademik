<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MataKuliahController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('mahasiswa', MahasiswaController::class);
});

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::apiResource('matkul', MataKuliahController::class)->only(['index', 'show', 'store']);
    Route::get('mahasiswa/{mahasiswa}/transkrip', [MahasiswaController::class, 'transkrip']);
});