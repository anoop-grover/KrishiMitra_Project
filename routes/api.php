<?php

use App\Http\Controllers\Api\AdvisoryApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    Route::get('/crops', [AdvisoryApiController::class, 'crops'])->name('crops');
    Route::get('/weather/{district}', [AdvisoryApiController::class, 'weather'])->whereAlpha('district')->name('weather');
    Route::post('/recommend', [AdvisoryApiController::class, 'recommend'])->name('recommend');
});
