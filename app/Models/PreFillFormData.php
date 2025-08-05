<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PreFillFormData extends Model
{
    use SoftDeletes;
    protected $fillable = ['email', 'title', 'first_name', 'last_name', 'designation', 'organization', 'address', 'city', 'country', 'pincode', 'phone', 'landline', 'website', 'profession', 'session', 'aia_number', 'city_of_residance', 'extra_1', 'extra_2', 'extra_3', 'registered_at'];
}
