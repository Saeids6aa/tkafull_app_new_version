<?php

use App\Http\Controllers\Api\ApicampaignsController;
use App\Http\Controllers\Api\ApiCampsController;
use App\Http\Controllers\Api\ApiFamiliyController;
use App\Http\Controllers\Api\ApiIndexController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/get-families', [ApiFamiliyController::class, 'index']);
    Route::post('/add-familiy', [ApiFamiliyController::class, 'store']);

    Route::get('/camps', [ApiCampsController::class, 'index']);

    Route::get('/get-campaigns', [ApicampaignsController::class, 'index']);
    Route::get('/show_campaign/{id}', [ApicampaignsController::class, 'show']);
    Route::get('/campaign_delevery', [ApicampaignsController::class, 'campaign_delevery']);
    Route::get('/campaign_distribution', [ApicampaignsController::class, 'campaign_distribution']);
    Route::post('/search-family-campaign', [ApicampaignsController::class, 'searchFamilyInCampaign']);
    Route::post('/document-delevery', [ApicampaignsController::class, 'documentDelevery']);

    Route::get('/statistics', [ApiIndexController::class, 'index']);


    Route::middleware('auth:api')->group(function () {
        Route::post('/admin/logout', [AuthController::class, 'logout']);
        Route::put('/admin/profile-update', [AuthController::class, 'profile_update']);
    });
});
