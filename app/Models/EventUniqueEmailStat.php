<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventUniqueEmailStat extends Model
{
    protected $fillable = ['event_id', 'campaign_id',  'email', 'open_c', 'click_c', 'bounce_c', 'unopen_c', 'unsubscribe_c'];
}
