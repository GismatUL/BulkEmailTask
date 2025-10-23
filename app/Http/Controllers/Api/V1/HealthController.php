<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function app()
    {
        return response()->json(['status'=>'ok']);
    }
    public function queue()
    {
        return response()->json([
            'redis' => Cache::store('redis')->getConnection() ? 'ok' : 'fail',
            'failed_jobs' => DB::table('failed_jobs')->count(),
        ]);
    }
}
