<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EmailerName;

class EmailerCount extends Model
{
    protected $fillable = ['campaign_id', 'campaign_name', 'file_name', 'opens_count', 'clicks_count', 'bounces_count', 'unopens_count', 'unsubscribes_count'];

    public function emailer_name()
    {
        return $this->belongsTo(EmailerName::class, 'campaign_id', 'id');
    }
}
