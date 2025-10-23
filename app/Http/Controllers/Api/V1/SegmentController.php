<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreSegmentRequest;
use App\Models\Segment;
use App\Services\SegmentService;
use Illuminate\Http\Request;

class SegmentController extends Controller
{
    public function index(Request $request)
    {
        $data = app(SegmentService::class)->index($request);

        return response()->json($data);
    }

    public function store(StoreSegmentRequest $req)
    {
        $seg = Segment::create([
            'name' => $req->input('name'),
            'filter_json' => $req->input('filter_json'),
        ]);
        return response()->json(['id'=>$seg->id,'name'=>$seg->name,'filter_json'=>$seg->filter_json]);
    }

    public function preview($id)
    {
        $seg = Segment::findOrFail($id);
        $data = app(SegmentService::class)->preview($seg->filter_json);
        return response()->json($data);
    }
}
