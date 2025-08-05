<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EmailerName;

class ZakwofEvent extends Model
{
    protected $table = 'zakwof_events';
    protected $fillable = ['zakwof_post_id', 'post_content', 'post_title', 'post_status', 'post_name', 'post_type', 'event_start_date', 'event_start_time', 'event_end_time', 'event_venue', 'event_featured_image', 'open_graph_image'];

    public function tickets()
    {
        return $this->hasMany(EmailerName::class, 'wof_event_id', 'id');
    }
}
