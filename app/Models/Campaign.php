<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','segment_id','segment_ref','subject','template_key','from_email',
        'status','total_recipients','sent_count','error_count',
        'chunk_size','rate_per_min','max_retries'
    ];
    protected $casts = [
        'segment_ref'=>'array',
        'total_recipients'=>'int','sent_count'=>'int','error_count'=>'int'
    ];
    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }
    public function recipients()
    {
        return $this->hasMany(CampaignRecipient::class);
    }
}
