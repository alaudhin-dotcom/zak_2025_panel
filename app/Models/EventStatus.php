<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventStatus extends Model
{
    protected $table = 'event_status';
    protected $fillable = ['event_id', 'user_id', 'status_description', 'created_at', 'updated_at'];

    public function user(){
       return $this->belongsTo(User::class);
    }

    public function event(){
       return $this->belongsTo(Event::class);
    }
}
