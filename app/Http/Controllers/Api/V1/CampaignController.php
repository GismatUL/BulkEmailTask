<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreCampaignRequest;
use App\Domain\Segments\UserSegmentRepository;
use App\Jobs\QueueCampaignJob;
use App\Models\Campaign;
use App\Models\Segment;
use App\Services\CampaignService;
use App\Services\SegmentService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function store(StoreCampaignRequest $req)
    {
        $seg = $req->input('segment_id') ? Segment::findOrFail($req->integer('segment_id')) : null;
        $filter = $seg ? $seg->filter_json : $req->input('filter_json', []);
        $campaign = Campaign::create([
            'name' => $req->input('name'),
            'subject' => $req->input('subject'),
            'template_key' => $req->input('template_key'),
            'from_email' => $req->input('from_email', config('mailpipe.from_email')),
            'segment_id' => optional($seg)->id,
            'segment_ref' => $seg?->name,
            'status' => 'draft',
        ]);


        $total = app(SegmentService::class)->count($filter);
        $campaign->update(['total_recipients'=>$total]);
        return response()->json(['id'=>$campaign->id,'status'=>$campaign->status,'total_recipients'=>$total]);
    }


    public function queue($id)
    {
        $c = Campaign::findOrFail($id);

        if (!in_array($c->status, ['draft','failed'])) {
            return response()->json(['code'=>'VALIDATION_ERROR','message'=>'Already queued or sending'], 409);
        }

        $filter = optional($c->segment)->filter_json ?? [];
        $total  = app(UserSegmentRepository::class)->count($filter);

        $c->update(['status' => $total ? 'sending' : 'done', 'total_recipients' => $total]);

        if ($total) {
            QueueCampaignJob::dispatch($c->id);
        }

        return response()->json(['queued' => (bool)$total, 'id' => $c->id, 'status' => $c->status, 'total_recipients' => $total]);
    }


    public function show($id)
    {
        return app(CampaignService::class)->get($id);
    }

    public function stats($id)
    {
        return app(CampaignService::class)->stats($id);
    }

    public function index(Request $request)
    {
        return app(CampaignService::class)->index($request);
    }


}
