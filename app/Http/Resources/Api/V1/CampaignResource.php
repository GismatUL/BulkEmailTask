<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'segment_id'       => $this->segment_id,
            'segment_ref'      => $this->segment_ref,
            'subject'          => $this->subject,
            'template_key'     => $this->template_key,
            'from_email'       => $this->from_email,
            'status'           => $this->status,
            'total_recipients' => (int) $this->total_recipients,
            'sent_count'       => (int) $this->sent_count,
            'error_count'      => (int) $this->error_count,
            'created_at'       => optional($this->created_at)->toISOString(),
            'updated_at'       => optional($this->updated_at)->toISOString(),
        ];
    }
}
