<?php

use App\Http\Controllers\Api\CommunityContentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('/communities', [CommunityContentController::class, 'index']);
    Route::get('/communities/{id}', [CommunityContentController::class, 'show']);
});
