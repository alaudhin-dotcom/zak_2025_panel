<?php

namespace App\Models;

use App\Models\FormData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionTiming extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'name', 'status'];

    public function formdataSession()
    {
        return $this->hasMany(FormData::class, 'session', 'id');
    }
}
