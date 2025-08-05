<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormDataFile extends Model
{
    use SoftDeletes;
    protected $fillable = ['form_data_id', 'qrcode_image_path', 'pass_1', 'pass_2', 'pass_3', 'apple_wallet_path', 'google_wallet_path'];

    public function formData()
    {
        return $this->belongsTo(FormData::class);
    }
}
