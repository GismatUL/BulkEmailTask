<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Segment extends Model
{
    use HasFactory;
    protected $fillable = ['name','filter_json'];
    protected $casts = ['filter_json' => 'array'];
    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}
