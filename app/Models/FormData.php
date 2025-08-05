<?php

namespace App\Models;

use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\Country;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormData extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'ticket_id', 'status', 'serial_no', 'unique_code', 'email', 'title', 'first_name', 'last_name', 'designation', 'organization', 'address', 'city', 'country', 'pincode', 'phone', 'landline', 'website', 'profession', 'profession_custom', 'session', 'aia_number', 'city_of_residance', 'extra_1', 'extra_2', 'extra_3', 'registered_at', 'ip_address', 'comments', 'leads'];
    public function file()
    {
        return $this->hasOne(FormDataFile::class);
    }
    public function professionRelation()
    {
        return $this->belongsTo(Profession::class, 'profession', 'id');
    }

    public function sessionTiming()
    {
        return $this->belongsTo(SessionTiming::class, 'session', 'id');
    }
    public function country_name()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }
}
