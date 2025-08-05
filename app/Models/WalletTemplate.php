<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WalletTemplate extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'ticket_id', 'apple_header_banner', 'event_description', 'agenda_url', 'venue_link', 'calendar_link', 'latitude_longitude', 'about_event', 'bgcolor', 'text_color'];
}
