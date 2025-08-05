<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ZakwofEvent;
use App\Models\EmailerCount;

class EmailerName extends Model
{
    protected $fillable = ['wof_event_id', 'emailer_name', 'emailer_date'];

    public function zakwof_event()
    {
        return $this->belongsTo(ZakwofEvent::class, 'wof_event_id', 'id');
    }
    public function emailer_count()
    {
        return $this->hasOne(EmailerCount::class, 'campaign_id', 'id');
    }
}
