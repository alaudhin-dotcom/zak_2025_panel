<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormTemplate extends Model
{
    protected $casts = [
        'field_data' => 'array',
    ];
}
