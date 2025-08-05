<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Open extends Model
{
    protected $fillable = ['email', 'created', 'device', 'event_id', 'leads', 'file_name'];
}
