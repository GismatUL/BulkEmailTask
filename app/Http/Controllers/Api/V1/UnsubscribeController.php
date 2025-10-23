<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Unsubscribe;
use Illuminate\Http\Request;

class UnsubscribeController extends Controller
{
    public function handle(Request $r, $uid, $cid)
    {
        Unsubscribe::firstOrCreate(['user_id'=>$uid], ['reason'=>'user_clicked']);
        return response('\x3ch1\x3eSiz uğurla unsubscribe etdiniz.\x3c/h1\x3e', 200)
            ->header('Content-Type','text/html');
    }
}
