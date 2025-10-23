<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Api\V1\CampaignController;
use App\Models\IdempotencyKey;
use Closure;

class IdempotencyMiddleware
{
    public function handle($request, Closure $next)
    {
        $key = $request->header('Idempotency-Key');
        if (!$key) return response()->json(['code'=>'VALIDATION_ERROR','message'=>'Idempotency-Key header required'],422);


        $hash = hash('sha256', $request->path().'|'.$request->getMethod().'|'.json_encode($request->all()));
        $existing = IdempotencyKey::where('key',$key)->first();


        if ($existing) {
            if ($existing->request_hash !== $hash) {
                return response()->json(['code'=>'IDEMPOTENT_REPLAY','message'=>'Key already used with different request'],409);
            }
            if ($existing->resource_id) {
                return app(CampaignController::class)->show($existing->resource_id);
            }
        }


        $response = $next($request);


        if ($response->status() >= 200 && $response->status() < 300) {
            $resourceId = data_get($response->getOriginalContent(),'id');
            IdempotencyKey::updateOrCreate(['key'=>$key],[
                'endpoint'=>$request->path(),
                'request_hash'=>$hash,
                'resource_id'=>$resourceId,
            ]);
        }


        return $response;
    }
}
