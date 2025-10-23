<?php


use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CampaignController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\SegmentController;
use App\Http\Controllers\Api\V1\UnsubscribeController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function(){
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/health', [HealthController::class,'app']);
    Route::get('/health/queue', [HealthController::class,'queue']);


    Route::middleware(['auth:sanctum', 'api.headers'])->group(function(){
        Route::apiResource('segments', SegmentController::class)->only(['index','store']);
        Route::get('segments/{id}/preview', [SegmentController::class,'preview']);


        Route::post('campaigns', [CampaignController::class,'store'])->middleware('idempotency');
        Route::post('campaigns/{id}/queue', [CampaignController::class,'queue']);
        Route::get('campaigns/{id}', [CampaignController::class,'show']);
        Route::get('campaigns/{id}/stats', [CampaignController::class,'stats']);
        Route::get('campaigns', [CampaignController::class,'index']);
        Route::post('campaigns/{id}/test-send', [CampaignController::class,'testSend']);
    });
});

Route::get('/unsubscribe/{uid}/{cid}', [UnsubscribeController::class,'handle'])
    ->name('unsubscribe')->middleware('signed');
