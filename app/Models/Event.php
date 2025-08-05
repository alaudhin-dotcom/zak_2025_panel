<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Event extends Model
{
    use SoftDeletes;
    protected $fillable = ['default_url', 'eventName', 'eventEmail', 'startDate', 'endDate', 'eventDateTime', 'timeZone', 'eventImage', 'venue', 'country', 'city', 'website', 'eventStatus', 'alert_type', 'colour_code']; // Add other relevant columns

    // Define the relationship: Each event belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'eventEmail');
    }
}
