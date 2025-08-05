<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bounce extends Model
{
    protected $fillable = ['email', 'created', 'event_id', 'leads', 'file_name'];
}
