<?php

namespace App\Services;

use App\Http\Resources\Api\V1\CampaignResource;
use App\Jobs\SendEmailChunkJob;
use App\Models\Campaign;

final class CampaignService
{
    public function index($request)
    {
        $q = Campaign::query();

        if ($request->filled('status')) {
            $q->whereIn('status', (array) $request->input('status'));
        }
        if ($request->filled('segment_id')) {
            $q->where('segment_id', $request->integer('segment_id'));
        }
        if ($request->filled('q')) {
            $term = $request->input('q');
            $q->where(fn($s) => $s->where('name','like',"%{$term}%")->orWhere('subject','like',"%{$term}%"));
        }

        $allowedSort = ['id','created_at','status','sent_count','error_count','total_recipients'];
        $sortBy  = in_array($request->input('sort_by','id'), $allowedSort, true) ? $request->input('sort_by','id') : 'id';
        $sortDir = strtolower($request->input('sort_dir','desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = max(1, min((int)$request->input('per_page', 25), 100));

        $items = $q->orderBy($sortBy, $sortDir)->paginate($perPage);

        return CampaignResource::collection($items);
    }
    public function fanOut(int $campaignId): void
    {
        $campaign = Campaign::findOrFail($campaignId);
        $filter   = $this->filtersForCampaign($campaign);

        $chunkSize = (int) config('mailpipe.chunk_size');
        $chunk = [];

        foreach ($this->repo->cursorIds($filter) as $uid) {
            $chunk[] = $uid;
            if (count($chunk) >= $chunkSize) {
                SendEmailChunkJob::dispatch($campaignId, $chunk);
                $chunk = [];
            }
        }
        if ($chunk) SendEmailChunkJob::dispatch($campaignId, $chunk);
    }

    public function get(int $campaignId): CampaignResource
    {
        $campaign = Campaign::findOrFail($campaignId);

        return CampaignResource::make($campaign);
    }

    public function stats($id)
    {
        $stat = Campaign::findOrFail($id);

        return response()->json([
            'total_recipients' => (int) $stat->total_recipients,
            'sent_count'       => (int) $stat->sent_count,
            'error_count'      => (int) $stat->error_count,
            'status'           => (string) $stat->status,
        ]);
    }

}

