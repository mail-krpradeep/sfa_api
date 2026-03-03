<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Masters\CityController;
use App\Http\Controllers\Api\Masters\StateController;
use App\Http\Controllers\Api\Masters\ZoneController;

Route::post('login', [AuthController::class, 'login']);

Route::group([
    'middleware' => 'api',
    'prefix' => 'masters',
], function () {

    // Route::apiResource('zones', ZoneController::class);

    // Route::apiResource('states', ZoneController::class);
    // Route::apiResource('cities', ZoneController::class);
    // Route::apiResource('labs', ZoneController::class);
    // Route::apiResource('headquarters', ZoneController::class);

    // sale - allotment
    // sales-allowance/limits

    Route::get('zones', [ZoneController::class, 'index']);
    Route::post('zones/add', [ZoneController::class, 'store']);
    Route::post('zones/edit', [ZoneController::class, 'update']);
    Route::post('zones/delete', [ZoneController::class, 'destroy']);
    Route::get('zones/details', [ZoneController::class, 'show']);
    Route::get('search/zones', [ZoneController::class, 'search']);

    Route::get('states', [StateController::class, 'index']);
    Route::post('states/add', [StateController::class, 'store']);
    Route::post('states/edit', [StateController::class, 'update']);
    Route::post('states/delete', [StateController::class, 'destroy']);
    Route::get('states/details', [StateController::class, 'show']);

    Route::get('cities', [CityController::class, 'index']);
    Route::post('cities/add', [CityController::class, 'store']);
    Route::post('cities/edit', [CityController::class, 'update']);
    Route::post('cities/delete', [CityController::class, 'destroy']);
    Route::get('cities/details', [CityController::class, 'show']);

});
