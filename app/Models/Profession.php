<?php

namespace App\Models;

use App\Models\FormData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profession extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'name', 'status', 'sort_order'];

    public function formdataProfession()
    {
        return $this->hasMany(FormData::class, 'profession', 'id');
    }
}
